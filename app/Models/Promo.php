<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Promo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'type', 'is_active', 'scope', 'buy_qty', 'free_qty', 'free_pick', 'min_unit_price', 'package_price', 'target_ids', 'components'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'buy_qty' => 'integer', 'free_qty' => 'integer', 'min_unit_price' => 'integer', 'package_price' => 'integer', 'target_ids' => 'array', 'components' => 'array'];
    }
}
