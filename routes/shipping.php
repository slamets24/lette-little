<?php

use App\Http\Controllers\BiteshipWebhookController;
use App\Http\Controllers\ShippingRateController;
use Illuminate\Support\Facades\Route;

Route::post('checkout/shipping-rates', ShippingRateController::class)->middleware('throttle:30,1')->name('shipping.rates');
Route::post('webhooks/biteship', BiteshipWebhookController::class)->middleware('throttle:120,1')->name('shipping.biteship.webhook');
