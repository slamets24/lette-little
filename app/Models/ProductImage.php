<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicPageCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    use FlushesPublicPageCache, HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = ['product_id', 'disk', 'path', 'google_drive_file_id', 'alt_text', 'sort_order', 'is_primary'];

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_primary' => 'boolean',
        ];
    }
}
