<?php

namespace App\Services;

use App\Exceptions\DuplicateCheckinException;
use App\Exceptions\GymException;
use App\Exceptions\MembershipExpiredException;
use App\Exceptions\NoActiveMembershipException;
use App\Exceptions\PaymentFailedException;
use App\Models\Checkin;
use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Subscription;
use App\Services\Concerns\ActivityLogTrait;
use App\Services\Membership\MembershipPlan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Service Layer — seluruh logika bisnis gym dikumpulkan di sini.
 * Controller hanya menangani HTTP request/response.
 *
 * MATERI PBO:
 * - final class (tidak boleh di-extend)
 * - Trait ActivityLogTrait
 * - Polymorphism: MembershipPlan::fromPackage() mengembalikan
 *   MonthlyPlan atau PersonalTrainerPlan sesuai plan_type
 * - Interface AccessCheckInterface dipakai untuk validasi akses
 * - Try-catch + Custom Exception (GymException & turunannya)
 * - Relasi objek: method menerima/ mengembalikan model Eloquent
 */
final class GymService
{
    use ActivityLogTrait;

    /**
     * Buat langganan member untuk sebuah paket.
     * Harga & tanggal akhir ditentukan oleh MembershipPlan (polymorphic).
     */
    public function subscribe(Member $member, Package $package, Carbon $startDate): Subscription
    {
        try {
            return DB::transaction(function () use ($member, $package, $startDate) {
                /** @var MembershipPlan $plan */
                $plan = MembershipPlan::fromPackage($package, $startDate);

                $subscription = Subscription::create([
                    'member_id' => $member->id,
                    'package_id' => $package->id,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $plan->calculateEndDate()->toDateString(),
                    'price' => $plan->finalPrice(),
                    'status' => 'active',
                ]);

                $this->recordActivity(
                    'subscription_created',
                    $member->id,
                    "Langganan {$plan->planName()} dibuat untuk {$member->name} (Rp " . number_format($plan->finalPrice(), 0, ',', '.') . ')'
                );

                return $subscription;
            });
        } catch (GymException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new GymException('Gagal membuat langganan: ' . $e->getMessage(), 0, $e);
        }
    }

    /** Batalkan langganan (soft-cancel, data tetap tersimpan). */
    public function cancelSubscription(Subscription $subscription): void
    {
        try {
            $subscription->update(['status' => 'cancelled']);
            $this->recordActivity(
                'subscription_cancelled',
                $subscription->member_id,
                "Langganan #{$subscription->id} dibatalkan"
            );
        } catch (\Throwable $e) {
            throw new GymException('Gagal membatalkan langganan: ' . $e->getMessage(), 0, $e);
        }
    }

    /**
     * Check-in member ke gym.
     * Melempar custom exception bila aturan bisnis dilanggar.
     */
    public function checkIn(Member $member): Checkin
    {
        try {
            $subscription = $member->activeSubscription();
            if (! $subscription) {
                throw new NoActiveMembershipException("Member {$member->name} tidak memiliki langganan aktif.");
            }

            /** @var MembershipPlan $plan */
            $plan = MembershipPlan::fromPackage(
                $subscription->package,
                Carbon::parse($subscription->start_date)
            );

            if (! $plan->canAccess($member)) {
                throw new MembershipExpiredException(
                    'Akses gym ditolak: ' . $plan->denialReason($member)
                );
            }

            $sudahDiDalam = Checkin::where('member_id', $member->id)
                ->where('status', 'in')
                ->exists();
            if ($sudahDiDalam) {
                throw new DuplicateCheckinException("Member {$member->name} masih di dalam gym (belum checkout).");
            }

            $checkin = Checkin::create([
                'member_id' => $member->id,
                'checked_in_at' => now(),
                'status' => 'in',
            ]);

            $this->recordActivity('checkin', $member->id, "Check-in {$member->name} ({$plan->planName()})");

            return $checkin;
        } catch (GymException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new GymException('Gagal check-in: ' . $e->getMessage(), 0, $e);
        }
    }

    /** Check-out member dari gym. */
    public function checkOut(Checkin $checkin): void
    {
        try {
            if ($checkin->status === 'in') {
                $checkin->update([
                    'checked_out_at' => now(),
                    'status' => 'out',
                ]);
                $this->recordActivity('checkout', $checkin->member_id, 'Check-out selesai');
            }
        } catch (\Throwable $e) {
            throw new GymException('Gagal check-out: ' . $e->getMessage(), 0, $e);
        }
    }

    /** Catat pembayaran member. */
    public function recordPayment(array $data): Payment
    {
        try {
            return DB::transaction(function () use ($data) {
                $payment = Payment::create($data);

                $member = Member::find($data['member_id']);
                $this->recordActivity(
                    'payment',
                    $data['member_id'],
                    'Pembayaran Rp ' . number_format($payment->amount, 0, ',', ',') .
                        ' via ' . strtoupper($payment->method) .
                        ($member ? " untuk {$member->name}" : '')
                );

                return $payment;
            });
        } catch (GymException $e) {
            throw $e;
        } catch (\Throwable $e) {
            throw new PaymentFailedException('Gagal mencatat pembayaran: ' . $e->getMessage(), 0, $e);
        }
    }
}
