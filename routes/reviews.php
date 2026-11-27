<?php

use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\ProductReviewController;
use Illuminate\Support\Facades\Route;

Route::post('reviews/{orderItem}', [ProductReviewController::class, 'store'])
    ->middleware(['auth', 'verified', 'throttle:10,1'])->name('reviews.store');

Route::post('orders/{order}/payment-proof', [PaymentProofController::class, 'store'])->middleware('throttle:10,1')->name('orders.payment-proof.store');
Route::get('orders/{order}/payment-proof', [PaymentProofController::class, 'show'])->name('orders.payment-proof.show');
