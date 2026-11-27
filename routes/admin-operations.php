<?php

use App\Http\Controllers\Admin\AdminCartController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\RestoreController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\PaymentProofController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('reports/sales', [SalesReportController::class, 'index'])->name('reports.sales');
    Route::get('reports/sales/export', [SalesReportController::class, 'export'])->name('reports.sales.export');
    Route::get('reports/sales/template', [SalesReportController::class, 'template'])->name('reports.sales.template');
    Route::get('carts', [AdminCartController::class, 'index'])->name('carts.index');
    Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::post('reviews/{testimonial}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
    Route::post('reviews/{testimonial}/unpublish', [ReviewController::class, 'unpublish'])->name('reviews.unpublish');
    Route::post('orders/{order}/payment-proof/approve', [PaymentProofController::class, 'approve'])->name('orders.payment-proof.approve');
    Route::post('orders/{order}/payment-proof/reject', [PaymentProofController::class, 'reject'])->name('orders.payment-proof.reject');

    Route::middleware('superadmin')->group(function (): void {
        Route::delete('carts/{cartItem}', [AdminCartController::class, 'destroy'])->name('carts.destroy');
        Route::get('reviews/create', [ReviewController::class, 'create'])->name('reviews.create');
        Route::post('reviews', [ReviewController::class, 'store'])->name('reviews.store');
        Route::get('reviews/{testimonial}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
        Route::put('reviews/{testimonial}', [ReviewController::class, 'update'])->name('reviews.update');
        Route::delete('reviews/{testimonial}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
        Route::get('restore', [RestoreController::class, 'index'])->name('restore.index');
        Route::post('restore/{type}/{id}', [RestoreController::class, 'restore'])->whereNumber('id')->name('restore.restore');
        Route::delete('restore/{type}/{id}', [RestoreController::class, 'destroy'])->whereNumber('id')->name('restore.destroy');
        Route::patch('users/{user}/password', [AdminUserController::class, 'updatePassword'])->name('users.password');
        Route::delete('orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    });
});
