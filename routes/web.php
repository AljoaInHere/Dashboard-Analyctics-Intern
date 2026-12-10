<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified', 'role:admin|user'])->group(function () {
    Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'role:admin|user'])
    ->name('dashboard');;
});

require __DIR__.'/settings.php';
use App\Http\Controllers\Api\TrafficAnalyticsController;

Route::middleware(['auth'])->prefix('api/v1/analytics')->name('api.analytics.')->group(function () {
    Route::get('/summary', [TrafficAnalyticsController::class, 'summary'])->name('summary');
    Route::get('/regional', [TrafficAnalyticsController::class, 'regional'])->name('regional');
    Route::get('/suppliers', [TrafficAnalyticsController::class, 'suppliers'])->name('suppliers');
    Route::get('/senders', [TrafficAnalyticsController::class, 'senders'])->name('senders');
    Route::get('/hourly', [TrafficAnalyticsController::class, 'hourly'])->name('hourly');
});