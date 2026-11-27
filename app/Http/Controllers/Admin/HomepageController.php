<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateHomepageRequest;
use App\Models\Product;
use App\Services\Admin\StoreContentManager;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class HomepageController extends Controller
{
    public function index(StoreContentManager $content): Response
    {
        return Inertia::render('admin/homepage/Index', [
            'settings' => $content->admin(),
            'products' => Product::query()->active()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(UpdateHomepageRequest $request, StoreContentManager $content): RedirectResponse
    {
        $content->saveHomepage($request->validated());

        return back()->with('success', 'Halaman depan disimpan.');
    }
}
