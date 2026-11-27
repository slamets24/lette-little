<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Models\Collection;
use App\Models\EventPromo;
use App\Models\Promo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CatalogManager
{
    public function saveCategory(?Category $category, array $data): Category
    {
        $category ??= new Category;
        $payload = Arr::except($data, ['image', 'size_chart', 'remove_image', 'remove_size_chart']);
        $this->image($payload, $data, 'image', 'image_path', 'categories', $category, 'remove_image');
        $this->image($payload, $data, 'size_chart', 'size_chart_path', 'categories', $category, 'remove_size_chart');
        $category->fill($payload)->save();

        return $category;
    }

    public function deleteCategory(Category $category): void
    {
        if ($category->products()->withTrashed()->exists() || $category->children()->withTrashed()->exists()) {
            throw ValidationException::withMessages(['category' => 'Pindahkan produk dan kategori anak sebelum menghapus kategori.']);
        }
        $category->delete();
    }

    public function saveCollection(?Collection $collection, array $data): Collection
    {
        return DB::transaction(function () use ($collection, $data): Collection {
            $collection ??= new Collection;
            $payload = Arr::except($data, ['product_ids', 'banner_image', 'remove_banner']);
            $this->image($payload, $data, 'banner_image', 'banner_image', 'collections', $collection, 'remove_banner');
            $collection->fill($payload)->save();
            $sync = [];
            foreach ($data['product_ids'] as $index => $id) {
                $sync[$id] = ['sort_order' => $index];
            }
            $collection->products()->sync($sync);

            return $collection;
        });
    }

    public function savePromo(?Promo $promo, array $data): Promo
    {
        $promo ??= new Promo;
        if ($data['type'] === 'bundle') {
            $data['scope'] = 'products';
            $data['buy_qty'] = $data['free_qty'] = null;
            $data['target_ids'] = [];
        } else {
            $data['components'] = [];
            $data['package_price'] = null;
            if ($data['scope'] === 'all') {
                $data['target_ids'] = [];
            }
        }
        $promo->fill($data)->save();

        return $promo;
    }

    public function saveEvent(?EventPromo $event, array $data): EventPromo
    {
        $event ??= new EventPromo;
        $payload = Arr::except($data, ['popup_image']);
        $this->image($payload, $data, 'popup_image', 'popup_image', 'promos', $event);
        $payload['weekday'] = $data['schedule_mode'] === 'weekday' ? $data['weekday'] : null;
        $payload['popup_version'] = (int) ($event->popup_version ?? 0) + 1;
        $event->fill($payload)->save();

        return $event;
    }

    private function image(array &$payload, array $data, string $input, string $column, string $directory, Model $model, ?string $remove = null): void
    {
        if (($data[$input] ?? null) instanceof UploadedFile) {
            $payload[$column] = $data[$input]->store($directory, 'public');
        } elseif ($remove && ($data[$remove] ?? false)) {
            $payload[$column] = null;
        }
    }
}
