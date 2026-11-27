<?php

use App\Http\Controllers\Admin\OrderShippingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin/orders')->name('admin.orders.')->group(function (): void {
    Route::post('{order}/biteship-shipment', [OrderShippingController::class, 'store'])->name('shipment');
    Route::patch('{order}/waybill', [OrderShippingController::class, 'waybill'])->name('waybill');
    Route::get('{order}/shipping-label', [OrderShippingController::class, 'label'])->name('shipping-label');
    Route::get('{order}/official-shipping-label', [OrderShippingController::class, 'officialLabel'])->name('official-label');
});
