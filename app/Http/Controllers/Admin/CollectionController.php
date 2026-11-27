<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveCollectionRequest;
use App\Models\Collection;
use App\Models\Product;
use App\Services\Admin\CatalogManager;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CollectionController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/collections/Index', ['collections' => Collection::query()->withCount('products')->orderBy('sort_order')->orderBy('name')->get()]);
    }

    public function create(): Response
    {
        return $this->form();
    }

    public function edit(Collection $collection): Response
    {
        return $this->form($collection);
    }

    public function store(SaveCollectionRequest $request, CatalogManager $catalog): RedirectResponse
    {
        $catalog->saveCollection(null, $request->validated());

        return redirect()->route('admin.collections.index')->with('success', 'Koleksi ditambahkan.');
    }

    public function update(SaveCollectionRequest $request, Collection $collection, CatalogManager $catalog): RedirectResponse
    {
        $catalog->saveCollection($collection, $request->validated());

        return redirect()->route('admin.collections.index')->with('success', 'Koleksi disimpan.');
    }

    public function destroy(Collection $collection): RedirectResponse
    {
        $collection->delete();

        return redirect()->route('admin.collections.index')->with('success', 'Koleksi dipindahkan ke pemulihan data.');
    }

    private function form(?Collection $collection = null): Response
    {
        return Inertia::render('admin/collections/Form', [
            'collection' => $collection,
            'products' => Product::query()->orderBy('name')->get(['id', 'name', 'slug', 'base_price', 'is_active']),
            'assignedProductIds' => $collection?->products()->pluck('products.id') ?? [],
        ]);
    }
}
