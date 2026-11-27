<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveCategoryRequest;
use App\Models\Category;
use App\Services\Admin\CatalogManager;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/categories/Index', ['categories' => Category::query()->with('parent:id,name')->withCount('products')->orderBy('sort_order')->orderBy('name')->get()]);
    }

    public function create(): Response
    {
        return $this->form();
    }

    public function edit(Category $category): Response
    {
        return $this->form($category);
    }

    public function store(SaveCategoryRequest $request, CatalogManager $catalog): RedirectResponse
    {
        $catalog->saveCategory(null, $request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Kategori ditambahkan.');
    }

    public function update(SaveCategoryRequest $request, Category $category, CatalogManager $catalog): RedirectResponse
    {
        $catalog->saveCategory($category, $request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Kategori disimpan.');
    }

    public function destroy(Category $category, CatalogManager $catalog): RedirectResponse
    {
        $catalog->deleteCategory($category);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori dipindahkan ke pemulihan data.');
    }

    private function form(?Category $category = null): Response
    {
        return Inertia::render('admin/categories/Form', [
            'category' => $category,
            'parentCategories' => Category::query()->when($category, fn ($query) => $query->whereKeyNot($category->id))->orderBy('name')->get(['id', 'name']),
        ]);
    }
}
