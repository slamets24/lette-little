<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductReviewRequest;
use App\Models\OrderItem;
use App\Services\ProductReviewService;
use Illuminate\Http\RedirectResponse;

class ProductReviewController extends Controller
{
    public function store(StoreProductReviewRequest $request, OrderItem $orderItem, ProductReviewService $reviews): RedirectResponse
    {
        $reviews->submit($request->user(), $orderItem, $request->validated());

        return back()->with('success', 'Terima kasih. Ulasan akan tampil setelah diperiksa admin.');
    }
}
