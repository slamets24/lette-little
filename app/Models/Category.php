<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = ['name', 'slug', 'description', 'image_path', 'sort_order', 'is_active'];

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * @param  Builder<Category>  $query
     * @return Builder<Category>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('categories.is_active', true);
    }

    /**
     * Active categories in storefront order.
     *
     * @return Collection<int, Category>
     */
    public static function activeForStorefront(): Collection
    {
        return static::query()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'description', 'image_path']);
    }

    /**
     * The category as the storefront pages render it.
     *
     * @return array{name: string, slug: string, image: string|null, intro: string|null}
     */
    public function toStorefront(): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'image' => $this->image_path,
            'intro' => $this->description,
        ];
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
