<?php

use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\StoreSettingsController;
use Illuminate\Support\Facades\Route;

Route::get('homepage', [HomepageController::class, 'index'])->name('homepage.index');
Route::post('homepage', [HomepageController::class, 'update'])->name('homepage.update');
Route::get('settings', [StoreSettingsController::class, 'index'])->name('settings.index');
Route::patch('settings', [StoreSettingsController::class, 'update'])->name('settings.update');
