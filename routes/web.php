<?php

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\MfaController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Root: arahkan otomatis ke login (guest) atau dashboard (auth).
|
*/

Route::get('/', function () {
    return auth()->check()
        ? to_route('dashboard')
        : to_route('login');
})->name('root');

/*
|--------------------------------------------------------------------------
| Auth (Breeze)
|--------------------------------------------------------------------------
| Pastikan file routes bawaan Breeze dimuat (login, register, reset, dll).
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Google OAuth
|--------------------------------------------------------------------------
*/
Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

/*
|--------------------------------------------------------------------------
| MFA (setup/challenge hanya untuk user yang sudah login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/mfa/setup', [MfaController::class, 'showSetup'])->name('mfa.setup.show');
    Route::post('/mfa/enable', [MfaController::class, 'enable'])->name('mfa.enable');
    Route::get('/mfa/challenge', [MfaController::class, 'showChallenge'])->name('mfa.challenge.show');
    Route::post('/mfa/challenge', [MfaController::class, 'verifyChallenge'])->name('mfa.challenge.verify');
    Route::delete('/mfa/disable', [MfaController::class, 'disable'])->name('mfa.disable');
});

/*
|--------------------------------------------------------------------------
| Protected Area
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','verified','mfa.required'])->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');

    // Services
    Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
    Route::post('/services', [ServiceController::class, 'store'])->name('services.store');
    Route::put('/services/{service}', [ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');
    Route::patch('/services/{service}/toggle', [ServiceController::class, 'toggle'])->name('services.toggle');

    // Bookings
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [BookingController::class, 'updateStatus'])->name('bookings.status');
    Route::patch('/bookings/{booking}/payment/mark-paid', [BookingController::class, 'markPaid'])->name('bookings.markPaid');

    // Settings
    Route::get('/settings/business', [SettingController::class, 'editBusiness'])->name('settings.business.edit');
    Route::put('/settings/business', [SettingController::class, 'updateBusiness'])->name('settings.business.update');

    Route::get('/settings/payment', [SettingController::class, 'editPayment'])->name('settings.payment.edit');
    Route::put('/settings/payment', [SettingController::class, 'updatePayment'])->name('settings.payment.update');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Fallback
|--------------------------------------------------------------------------
| Kalau user buka URL yang tidak ada, arahkan sesuai status login.
*/
Route::get('/media/{path}', [MediaController::class, 'public'])
    ->where('path', '.*')
    ->name('media.public');

Route::fallback(function () {
    return auth()->check()
        ? to_route('dashboard')
        : to_route('login');
});
