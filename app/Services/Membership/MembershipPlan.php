<?php

namespace App\Services\Membership;

use App\Models\Member;
use App\Models\Package;
use Carbon\Carbon;

/**
 * Abstract class untuk semua jenis paket membership gym.
 *
 * MATERI PBO:
 * - Abstract class & abstract method (planName, durationDays, basePrice)
 * - Encapsulation: property private, akses hanya lewat getter/ method
 * - Constructor & destructor (hitung instance aktif sebagai "resource")
 * - Static method (factory fromPackage, activeInstances)
 * - Implementasi interface AccessCheckInterface
 * - Template method: canAccess/denialReason memakai method abstract
 */
abstract class MembershipPlan implements AccessCheckInterface
{
    /** Static: jumlah instance plan yang sedang hidup (resource tracking). */
    private static int $activeInstances = 0;

    /** Encapsulation: private, hanya bisa diakses lewat method. */
    private Package $package;
    private Carbon $startDate;

    public function __construct(Package $package, ?Carbon $startDate = null)
    {
        $this->package = $package;
        $this->startDate = ($startDate ?? Carbon::today())->startOfDay();
        self::$activeInstances++;
    }

    /** Destructor: "melepaskan" instance — demonstrasi resource cleanup. */
    public function __destruct()
    {
        self::$activeInstances--;
    }

    /** Static method: jumlah instance plan yang masih aktif. */
    public static function activeInstances(): int
    {
        return self::$activeInstances;
    }

    /**
     * Factory statis — menghasilkan subclass yang tepat berdasarkan
     * plan_type pada Package (polymorphism).
     */
    public static function fromPackage(Package $package, ?Carbon $startDate = null): self
    {
        return match ($package->plan_type) {
            'personal_trainer' => new PersonalTrainerPlan($package, $startDate),
            default => new MonthlyPlan($package, $startDate),
        };
    }

    /* ---------- Encapsulation: getter ---------- */

    public function package(): Package
    {
        return $this->package;
    }

    public function startDate(): Carbon
    {
        return $this->startDate->copy();
    }

    /* ---------- Abstract methods (harus di-override subclass) ---------- */

    /** Nama tampilan plan, mis. "Bulanan" atau "Personal Trainer". */
    abstract public function planName(): string;

    /** Durasi plan dalam hari. */
    abstract protected function durationDays(): int;

    /** Harga dasar plan sebelum biaya tambahan. */
    abstract protected function basePrice(): float;

    /* ---------- Method konkret (template method pattern) ---------- */

    /** Biaya tambahan opsional — di-override oleh subclass bila perlu. */
    protected function extraFee(): float
    {
        return 0.0;
    }

    /** Harga akhir = harga dasar + biaya tambahan. */
    public function finalPrice(): float
    {
        return $this->basePrice() + $this->extraFee();
    }

    /** Tanggal berakhir membership dihitung dari tanggal mulai + durasi. */
    public function calculateEndDate(): Carbon
    {
        return $this->startDate->copy()->addDays($this->durationDays());
    }

    /** Apakah tanggal tertentu masih dalam masa aktif plan? */
    public function coversDate(Carbon $date): bool
    {
        $date = $date->copy()->startOfDay();

        return $date->gte($this->startDate) && $date->lte($this->calculateEndDate());
    }

    /* ---------- Implementasi AccessCheckInterface ---------- */

    public function canAccess(Member $member): bool
    {
        return $this->denialReason($member) === null;
    }

    public function denialReason(Member $member): ?string
    {
        if ($member->status !== 'active') {
            return 'Status member tidak aktif.';
        }
        if (Carbon::today()->lt($this->startDate)) {
            return 'Membership belum dimulai.';
        }
        if (Carbon::today()->gt($this->calculateEndDate())) {
            return 'Membership sudah kedaluwarsa.';
        }

        return null;
    }
}
