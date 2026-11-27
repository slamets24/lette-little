<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EventPromo extends Model
{
    use HasFactory, SoftDeletes;

    public const WEEKDAYS = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

    protected $fillable = ['name', 'is_active', 'schedule_mode', 'weekday', 'starts_at', 'ends_at', 'discount_enabled', 'discount_percent', 'discount_scope', 'selected_product_ids', 'popup_enabled', 'popup_title', 'popup_subtitle', 'popup_cta_text', 'popup_cta_url', 'popup_image', 'popup_version'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'weekday' => 'integer', 'starts_at' => 'date:Y-m-d', 'ends_at' => 'date:Y-m-d', 'discount_enabled' => 'boolean', 'discount_percent' => 'decimal:2', 'selected_product_ids' => 'array', 'popup_enabled' => 'boolean', 'popup_version' => 'integer'];
    }

    public function isWindowOpen(?CarbonInterface $at = null): bool
    {
        $now = ($at ?? now())->copy()->setTimezone('Asia/Jakarta');
        $today = $now->toDateString();
        if (! $this->is_active || ($this->starts_at && $today < $this->starts_at->toDateString()) || ($this->ends_at && $today > $this->ends_at->toDateString())) {
            return false;
        }

        return $this->schedule_mode !== 'weekday' || (int) $this->weekday === $now->dayOfWeekIso;
    }

    public static function activeEvent(?CarbonInterface $at = null): ?self
    {
        $events = static::query()->where('is_active', true)->latest('updated_at')->orderByDesc('id')->get();
        $active = $events
            ->filter(fn (self $event) => $event->isWindowOpen($at))
            ->sortBy(fn (self $event) => ['daterange' => 0, 'weekday' => 1, 'always' => 2][$event->schedule_mode] ?? 3)
            ->first();
        if (! $active && $events->isEmpty() && ! static::query()->exists()) {
            $percent = StoreContentSetting::activeWeekdaySalePercent($at);
            if ($percent > 0) {
                return new self(['name' => 'Promo mingguan', 'is_active' => true, 'schedule_mode' => 'always', 'discount_enabled' => true, 'discount_percent' => $percent, 'discount_scope' => 'all']);
            }
        }

        return $active;
    }

    public function statusLabel(): string
    {
        if (! $this->is_active) {
            return 'Nonaktif';
        }
        $today = now('Asia/Jakarta')->toDateString();
        if ($this->starts_at && $today < $this->starts_at->toDateString()) {
            return 'Belum dimulai';
        }
        if ($this->ends_at && $today > $this->ends_at->toDateString()) {
            return 'Selesai';
        }

        return $this->isWindowOpen() ? 'Aktif' : 'Terjadwal';
    }
}
