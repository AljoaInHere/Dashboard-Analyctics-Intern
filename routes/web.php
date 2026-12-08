<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified', 'role:admin|user'])->group(function () {
    Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'role:admin|user'])
    ->name('dashboard');;
});

require __DIR__.'/settings.php';