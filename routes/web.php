<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified', 'verified', 'role:admin|user', \App\Http\Middleware\EnsureOtpVerified::class])->group(function () {
    Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'verified', 'role:admin|user', \App\Http\Middleware\EnsureOtpVerified::class])
    ->name('dashboard');;
});

require __DIR__.'/settings.php';
use App\Http\Controllers\Api\TrafficAnalyticsController;

Route::middleware(['auth', \App\Http\Middleware\EnsureOtpVerified::class])->prefix('api/v1/analytics')->name('api.analytics.')->group(function () {
    Route::get('/summary', [TrafficAnalyticsController::class, 'summary'])->name('summary');
    Route::get('/regional', [TrafficAnalyticsController::class, 'regional'])->name('regional');
    Route::get('/suppliers', [TrafficAnalyticsController::class, 'suppliers'])->name('suppliers');
    Route::get('/senders', [TrafficAnalyticsController::class, 'senders'])->name('senders');
    Route::get('/hourly', [TrafficAnalyticsController::class, 'hourly'])->name('hourly');
});
Route::middleware(['auth', \App\Http\Middleware\EnsureOtpVerified::class])->group(function () {
    Route::get('/verify-otp', [\App\Http\Controllers\OtpVerificationController::class, 'show'])->name('otp.notice');
    Route::post('/verify-otp', [\App\Http\Controllers\OtpVerificationController::class, 'verify'])->name('otp.verify');
    Route::post('/verify-otp/resend', [\App\Http\Controllers\OtpVerificationController::class, 'resend'])->name('otp.resend');
});