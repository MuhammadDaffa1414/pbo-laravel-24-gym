<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckinController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('admin')->group(function () {
        Route::resource('members', MemberController::class)->except(['show']);
        Route::post('/members/{member}/restore', [MemberController::class, 'restore'])->name('members.restore');
        Route::resource('packages', PackageController::class)->except(['show']);
        Route::resource('subscriptions', SubscriptionController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::resource('checkins', CheckinController::class)->only(['index', 'create', 'store']);
        Route::post('/checkins/{checkin}/checkout', [CheckinController::class, 'checkout'])->name('checkins.checkout');
        Route::resource('payments', PaymentController::class)->only(['index', 'create', 'store', 'destroy']);
    });
});
