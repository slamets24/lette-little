<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewRequest;
use App\Models\Testimonial;
use App\Services\ProductReviewService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ReviewController extends Controller
{
    public function index(ProductReviewService $reviews): Response
    {
        return Inertia::render('admin/reviews/Index', $reviews->adminIndex());
    }

    public function create(ProductReviewService $reviews): Response
    {
        return Inertia::render('admin/reviews/Form', ['review' => null, 'items' => $reviews->formItems()]);
    }

    public function store(ReviewRequest $request, ProductReviewService $reviews): RedirectResponse
    {
        $reviews->transcribe($request->validated());

        return to_route('admin.reviews.index')->with('success', 'Ulasan pelanggan disimpan dan diterbitkan.');
    }

    public function edit(Testimonial $testimonial, ProductReviewService $reviews): Response
    {
        $testimonial->load('orderItem.order:id,order_number');

        return Inertia::render('admin/reviews/Form', ['review' => $reviews->present($testimonial), 'items' => []]);
    }

    public function update(ReviewRequest $request, Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update($request->safe()->only(['customer_name', 'rating', 'comment']));

        return to_route('admin.reviews.index')->with('success', 'Ulasan diperbarui.');
    }

    public function approve(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['approved_at' => now()]);

        return back()->with('success', 'Ulasan diterbitkan.');
    }

    public function unpublish(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['approved_at' => null]);

        return back()->with('success', 'Ulasan disembunyikan.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return back()->with('success', 'Ulasan dipindahkan ke pemulihan data.');
    }
}
