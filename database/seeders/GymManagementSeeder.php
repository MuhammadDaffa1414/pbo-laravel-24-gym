<?php

namespace Database\Seeders;

use App\Models\Checkin;
use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class GymManagementSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin
        User::create([
            'name' => 'Admin Gym',
            'email' => 'admin@gym.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Akun member (user) + data member terkait
        $memberUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'member@gym.com',
            'password' => Hash::make('password'),
            'role' => 'member',
        ]);

        // Paket membership
        $packages = collect([
            ['name' => 'Trial 7 Hari', 'duration_days' => 7, 'price' => 50000, 'description' => 'Paket coba-coba untuk member baru.', 'plan_type' => 'monthly'],
            ['name' => 'Bulanan', 'duration_days' => 30, 'price' => 150000, 'description' => 'Akses gym selama 30 hari.', 'plan_type' => 'monthly'],
            ['name' => '3 Bulan', 'duration_days' => 90, 'price' => 400000, 'description' => 'Akses gym selama 90 hari, lebih hemat.', 'plan_type' => 'monthly'],
            ['name' => 'Tahunan', 'duration_days' => 365, 'price' => 1200000, 'description' => 'Akses gym selama 1 tahun.', 'plan_type' => 'monthly'],
            ['name' => 'Personal Trainer', 'duration_days' => 30, 'price' => 300000, 'description' => 'Akses gym + 3 sesi personal trainer per minggu.', 'plan_type' => 'personal_trainer'],
        ])->map(fn ($p) => Package::create($p));

        // Member
        $membersData = [
            ['member_code' => 'MB-0001', 'name' => 'Budi Santoso', 'email' => 'budi@email.com', 'phone' => '081200000001', 'gender' => 'L', 'birth_date' => '1995-05-10', 'address' => 'Jl. Merdeka No. 1', 'status' => 'active', 'user_id' => $memberUser->id],
            ['member_code' => 'MB-0002', 'name' => 'Siti Aminah', 'email' => 'siti@email.com', 'phone' => '081200000002', 'gender' => 'P', 'birth_date' => '1998-08-22', 'address' => 'Jl. Sudirman No. 5', 'status' => 'active'],
            ['member_code' => 'MB-0003', 'name' => 'Andi Wijaya', 'email' => 'andi@email.com', 'phone' => '081200000003', 'gender' => 'L', 'birth_date' => '1990-01-15', 'address' => 'Jl. Gatot Subroto No. 10', 'status' => 'active'],
            ['member_code' => 'MB-0004', 'name' => 'Dewi Lestari', 'email' => 'dewi@email.com', 'phone' => '081200000004', 'gender' => 'P', 'birth_date' => '2000-11-30', 'address' => 'Jl. Ahmad Yani No. 22', 'status' => 'active'],
            ['member_code' => 'MB-0005', 'name' => 'Rudi Hartono', 'email' => 'rudi@email.com', 'phone' => '081200000005', 'gender' => 'L', 'birth_date' => '1988-03-05', 'address' => 'Jl. Diponegoro No. 8', 'status' => 'inactive'],
        ];

        $members = collect($membersData)->map(fn ($m) => Member::create($m));

        // Langganan + pembayaran + check-in contoh
        foreach ($members as $i => $member) {
            $package = $packages[$i % $packages->count()];
            $start = Carbon::today()->subDays(5);

            $sub = Subscription::create([
                'member_id' => $member->id,
                'package_id' => $package->id,
                'start_date' => $start->toDateString(),
                'end_date' => $start->copy()->addDays($package->duration_days)->toDateString(),
                'price' => $package->price,
                'status' => 'active',
            ]);

            Payment::create([
                'member_id' => $member->id,
                'subscription_id' => $sub->id,
                'amount' => $package->price,
                'method' => ['cash', 'transfer', 'qris'][$i % 3],
                'paid_at' => $start->toDateString(),
                'status' => 'paid',
            ]);

            Checkin::create([
                'member_id' => $member->id,
                'checked_in_at' => now()->subHours(2),
                'checked_out_at' => now()->subHour(),
                'status' => 'out',
            ]);
        }

        // Satu member sedang di dalam gym sekarang
        Checkin::create([
            'member_id' => $members[1]->id,
            'checked_in_at' => now()->subMinutes(30),
            'status' => 'in',
        ]);
    }
}
