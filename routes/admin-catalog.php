<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CollectionController;
use App\Http\Controllers\Admin\PromoController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::resource('categories', CategoryController::class)->except(['show', 'destroy']);
    Route::resource('collections', CollectionController::class)->except(['show', 'destroy']);
    Route::post('promos/events', [PromoController::class, 'storeEvent'])->name('promos.events.store');
    Route::get('promos/events/create', [PromoController::class, 'createEvent'])->name('promos.events.create');
    Route::get('promos/events/{eventPromo}/edit', [PromoController::class, 'editEvent'])->name('promos.events.edit');
    Route::patch('promos/events/{eventPromo}', [PromoController::class, 'updateEvent'])->name('promos.events.update');
    Route::patch('promos/events/{eventPromo}/toggle', [PromoController::class, 'toggleEvent'])->name('promos.events.toggle');
    Route::post('promos/events/{eventPromo}/duplicate', [PromoController::class, 'duplicateEvent'])->name('promos.events.duplicate');
    Route::resource('promos', PromoController::class)->except(['show', 'destroy']);
    Route::patch('promos/{promo}/toggle', [PromoController::class, 'toggle'])->name('promos.toggle');
    Route::middleware('superadmin')->group(function (): void {
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::delete('collections/{collection}', [CollectionController::class, 'destroy'])->name('collections.destroy');
        Route::delete('promos/events/{eventPromo}', [PromoController::class, 'destroyEvent'])->name('promos.events.destroy');
        Route::delete('promos/{promo}', [PromoController::class, 'destroy'])->name('promos.destroy');
    });
});
