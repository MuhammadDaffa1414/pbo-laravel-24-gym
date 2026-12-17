# Gym Management System — Laravel + PBO

Identitas Mahasiswa

Nama: Muhammad Daffa Saputra

NIM: 2025606601027

Kelas: STI-A

Mata Kuliah: Praktikum Pemrograman Berorientasi Objek (PBO)

Sistem manajemen gym berbasis Laravel 12 + MySQL, dikembangkan untuk tugas besar
Praktikum Pemrograman Berorientasi Objek (PBO).

## Fitur

- Login dengan role **Admin** dan **Member**
- CRUD Member (dengan SoftDeletes + restore)
- Paket membership dengan tipe plan: **Bulanan** dan **Personal Trainer**
- Pembuatan langganan (end date & harga dihitung otomatis oleh `MembershipPlan`)
- Check-in / check-out dengan validasi membership aktif (divalidasi `AccessCheckInterface`)
- Pencatatan pembayaran (cash / transfer / qris)
- Dashboard statistik admin & dashboard member
- Activity log untuk aksi bisnis (subscribe, check-in, checkout, payment)

## Struktur Folder Penting

```
app/
├── Exceptions/                  # Custom Exception (materi 10)
│   ├── GymException.php
│   ├── NoActiveMembershipException.php
│   ├── MembershipExpiredException.php
│   ├── DuplicateCheckinException.php
│   └── PaymentFailedException.php
├── Models/                      # Eloquent ORM (materi 12)
│   ├── User.php  Member.php  Package.php
│   ├── Subscription.php  Checkin.php  Payment.php  ActivityLog.php
├── Services/
│   ├── GymService.php           # Service Layer (materi 13) — final class
│   ├── Concerns/
│   │   └── ActivityLogTrait.php# Trait (materi 8)
│   └── Membership/
│       ├── AccessCheckInterface.php      # Interface (materi 5)
│       ├── MembershipPlan.php            # Abstract class (materi 1)
│       ├── MonthlyPlan.php               # extends MembershipPlan (materi 2)
│       └── PersonalTrainerPlan.php       # extends MembershipPlan (materi 3)
├── Http/Controllers/            # MVC — controller tipis, logika di GymService
└── Http/Middleware/EnsureUserIsAdmin.php
```

## Pemetaan 14 Materi PBO

| # | Materi | Implementasi |
|---|--------|--------------|
| 1 | Abstract Class | `App\Services\Membership\MembershipPlan` — abstract class dengan method abstract `planName()`, `durationDays()`, `basePrice()` |
| 2 | Inheritance (MonthlyPlan) | `App\Services\Membership\MonthlyPlan extends MembershipPlan` |
| 3 | Inheritance (PersonalTrainerPlan) | `App\Services\Membership\PersonalTrainerPlan extends MembershipPlan` — menambah `extraFee()` Rp75.000 dan method khusus `sessionsPerWeek()` |
| 4 | Overriding & Polymorphism | `extraFee()`, `planName()`, `durationDays()`, `basePrice()` di-override subclass; `MembershipPlan::fromPackage()` (static factory) mengembalikan tipe plan berbeda secara polimorf |
| 5 | Interface | `App\Services\Membership\AccessCheckInterface` — `canAccess(Member)` & `denialReason(Member)`; diimplementasikan `MembershipPlan` dan dipakai `GymService::checkIn()` untuk validasi akses gym |
| 6 | Encapsulation | Property `private` di `MembershipPlan` (`$package`, `$startDate`) dan `GymService` (method publik saja); konstanta `private const` di `PersonalTrainerPlan` |
| 7 | Constructor & Destructor | `MembershipPlan::__construct()` menginisialisasi plan & menambah counter instance; `__destruct()` menurunkan counter (`activeInstances()`) — pola resource tracking |
| 8 | Trait | `App\Services\Concerns\ActivityLogTrait` — method `recordActivity()` dipakai `GymService` untuk menulis ke tabel `activity_logs` |
| 9 | Static & Final | `MembershipPlan::fromPackage()` & `activeInstances()` (static), `private static int $activeInstances`; `final class GymService`, `final class MonthlyPlan`, `final class PersonalTrainerPlan`, exception subclass `final` |
| 10 | Custom Exception | `App\Exceptions\GymException` (base) + `NoActiveMembershipException`, `MembershipExpiredException`, `DuplicateCheckinException`, `PaymentFailedException` |
| 11 | Try-Catch | Semua method `GymService` (`subscribe`, `cancelSubscription`, `checkIn`, `checkOut`, `recordPayment`) membungkus logika bisnis dengan try-catch, melempar custom exception, dan me-rethrow `GymException` ke controller |
| 12 | Relasi Objek & Database | Model Eloquent: `Member hasMany Subscription/Checkin/Payment`, `Subscription belongsTo Member/Package`, `Package hasMany Subscription`, `Checkin/Payment belongsTo Member`, `ActivityLog belongsTo User/Member`; `Member::activeSubscription()` |
| 13 | MVC & Service Layer | Controller hanya menangani request/response & validasi form; seluruh logika bisnis (langganan, check-in, pembayaran) ada di `App\Services\GymService` yang di-inject via constructor |
| 14 | Unit Test & Feature Test | `tests/Unit/MembershipPlanTest.php` (8 test: factory, harga, tanggal akhir, akses, instance counter) dan `tests/Feature/GymFlowTest.php` (7 test: auth, check-in, exception, subscribe) — total 18 test pass |

## Alur Bisnis (integrasi PBO)

1. **Subscribe**: `SubscriptionController@store` → `GymService::subscribe()` → `MembershipPlan::fromPackage()` membuat `MonthlyPlan`/`PersonalTrainerPlan` → `finalPrice()` & `calculateEndDate()` dipakai menyimpan `Subscription` → dicatat ke `activity_logs`.
2. **Check-in**: `CheckinController@store` → `GymService::checkIn()` → plan dari paket langganan → `canAccess()` (interface) menolak member non-aktif/kedaluwarsa → lempar `MembershipExpiredException` / `DuplicateCheckinException` / `NoActiveMembershipException` → controller menangkap `GymException` → error ditampilkan ke user.
3. **Payment**: `PaymentController@store` → `GymService::recordPayment()` → `PaymentFailedException` bila gagal.

## Menjalankan

```cmd
cd /d "C:\xampp asli\htdocs\pbo-laravel-24-gym"
php artisan serve
```

Pastikan MySQL XAMPP aktif dan database `gym_management` sudah ada.

## Testing

```cmd
php artisan test
```

## Akun Demo

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@gym.com | password |
| Member | member@gym.com | password |
