<?php

namespace App\Models;

use App\Models\Concerns\FlushesPublicPageCache;
use Carbon\CarbonInterface;
use Database\Factories\StoreContentSettingFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Once;

class StoreContentSetting extends Model
{
    /** @use HasFactory<StoreContentSettingFactory> */
    use FlushesPublicPageCache, HasFactory;

    public const PAYMENT_METHODS = ['bank_transfer', 'midtrans'];

    public const MIDTRANS_CHANNELS = ['bca_va', 'echannel', 'bni_va', 'bri_va', 'permata_va', 'gopay', 'shopeepay', 'other_qris', 'credit_card'];

    public const COURIERS = ['jne' => 'JNE', 'sicepat' => 'SiCepat', 'anteraja' => 'AnterAja', 'jnt' => 'J&T Express', 'tiki' => 'TIKI', 'pos' => 'Pos Indonesia', 'ninja' => 'Ninja Xpress', 'lion' => 'Lion Parcel', 'idexpress' => 'ID Express', 'sap' => 'SAP Express', 'paxel' => 'Paxel', 'wahana' => 'Wahana', 'rpx' => 'RPX', 'jdl' => 'JDL', 'sentralcargo' => 'Sentral Cargo', 'dash_express' => 'Dash Express'];

    protected $fillable = ['key', 'value'];

    protected static function booted(): void
    {
        $forget = fn () => Once::flush();

        static::saved($forget);
        static::deleted($forget);
    }

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    public static function value(string $key, mixed $default = null): mixed
    {
        return self::allValues()[$key] ?? $default;
    }

    /**
     * Load every setting in one query, once per request.
     *
     * @return array<string, mixed>
     */
    private static function allValues(): array
    {
        return once(fn (): array => self::query()->get(['key', 'value'])->pluck('value', 'key')->all());
    }

    public static function putValue(string $key, mixed $value): void
    {
        self::query()->updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /** @return array{enabled: bool, methods: list<string>, midtrans_channels: list<string>} */
    public static function paymentSettings(): array
    {
        $settings = self::value('payment_settings', []);

        return [
            'enabled' => (bool) ($settings['enabled'] ?? true),
            'methods' => array_values(array_intersect($settings['methods'] ?? self::PAYMENT_METHODS, self::PAYMENT_METHODS)),
            'midtrans_channels' => array_values(array_intersect($settings['midtrans_channels'] ?? self::MIDTRANS_CHANNELS, self::MIDTRANS_CHANNELS)),
        ];
    }

    /** @return array{bank: string, account_number: string, account_name: string} */
    public static function bankTransferSettings(): array
    {
        return array_replace(['bank' => '', 'account_number' => '', 'account_name' => ''], array_filter(config('services.bank_transfer', []), fn ($value) => $value !== null), self::value('bank_transfer_settings', []));
    }

    /** @return array<string, mixed> */
    public static function shippingSettings(): array
    {
        $settings = array_replace([
            'biteship_enabled' => (bool) config('services.biteship.enabled', false),
            'couriers' => array_values(array_filter(explode(',', (string) config('services.biteship.couriers', 'jne,sicepat,jnt')))),
            'flat_shipping_cost' => (int) config('services.biteship.fallback_shipping_cost', 0),
            'free_shipping_enabled' => false,
            'free_shipping_threshold' => 200000,
            'free_shipping_max_subsidy' => null,
            'free_shipping_starts_at' => null,
            'free_shipping_ends_at' => null,
        ], self::value('shipping_settings', []));

        $settings['couriers'] = array_values(array_intersect($settings['couriers'], self::availableCouriers()));

        return $settings;
    }

    /** @return list<string> */
    public static function availableCouriers(): array
    {
        return array_keys(self::COURIERS);
    }

    public static function qualifiesForFreeShipping(float $subtotal, ?CarbonInterface $now = null): bool
    {
        $settings = self::shippingSettings();

        return $settings['free_shipping_enabled'] && $subtotal >= $settings['free_shipping_threshold'] && self::freeShippingWindowOpen($now, $settings);
    }

    /** @param array<string, mixed>|null $settings */
    public static function freeShippingWindowOpen(?CarbonInterface $now = null, ?array $settings = null): bool
    {
        $settings ??= self::shippingSettings();

        return self::windowOpen($now, ['starts_at' => $settings['free_shipping_starts_at'], 'ends_at' => $settings['free_shipping_ends_at']]);
    }

    /** @return array<string, mixed> */
    public static function weekdaySaleSettings(): array
    {
        return array_replace(['enabled' => false, 'schedule_mode' => 'weekday', 'weekday' => 5, 'percent' => 0.0, 'starts_at' => null, 'ends_at' => null], self::value('weekday_sale', []));
    }

    public static function activeWeekdaySalePercent(?CarbonInterface $now = null): float
    {
        $settings = self::weekdaySaleSettings();
        $now = ($now ?? now())->copy()->setTimezone('Asia/Jakarta');

        if (! $settings['enabled'] || ! self::windowOpen($now, $settings) || ($settings['schedule_mode'] === 'weekday' && $now->isoWeekday() !== (int) $settings['weekday'])) {
            return 0.0;
        }

        return min(100.0, max(0.0, (float) $settings['percent']));
    }

    /** @return list<array<string, mixed>> */
    public static function heroBanners(): array
    {
        return self::value('hero', []);
    }

    /** @return array<string, mixed> */
    public static function promoPopupSettings(): array
    {
        return array_replace(['enabled' => false, 'schedule_mode' => 'always', 'weekday' => 5, 'starts_at' => null, 'ends_at' => null, 'image' => null, 'title' => '', 'subtitle' => '', 'cta_text' => 'Shop collection', 'cta_url' => '/shop', 'version' => 1], self::value('promo_popup', []));
    }

    /** @return array<string, mixed>|null */
    public static function promoPopup(): ?array
    {
        $settings = self::promoPopupSettings();
        $now = now('Asia/Jakarta');

        if (! $settings['enabled'] || ! $settings['image'] || ! self::windowOpen($now, $settings) || ($settings['schedule_mode'] === 'weekday' && $now->isoWeekday() !== (int) $settings['weekday'])) {
            return null;
        }

        return $settings;
    }

    /** @param array<string, mixed> $settings */
    private static function windowOpen(?CarbonInterface $now, array $settings): bool
    {
        $today = ($now ?? now())->copy()->setTimezone('Asia/Jakarta')->toDateString();

        return (empty($settings['starts_at']) || $today >= $settings['starts_at']) && (empty($settings['ends_at']) || $today <= $settings['ends_at']);
    }
}
