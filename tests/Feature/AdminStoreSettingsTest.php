<?php

namespace Tests\Feature;

use App\Models\StoreContentSetting;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AdminStoreSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_settings_are_admin_only(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.settings.index'))->assertForbidden();
    }

    public function test_admin_can_save_bank_and_shipping_settings(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->patch(route('admin.settings.update'), [
            'section' => 'bank_transfer', 'bank' => 'BCA', 'account_name' => 'Lette Little', 'account_number' => '123 456',
        ])->assertSessionHasNoErrors();
        $this->assertSame('123456', StoreContentSetting::bankTransferSettings()['account_number']);
        $this->patch(route('admin.settings.update'), [
            'section' => 'shipping', 'biteship_enabled' => false, 'couriers' => [], 'flat_shipping_cost' => 15000,
            'free_shipping_enabled' => true, 'free_shipping_threshold' => 200000, 'free_shipping_max_subsidy' => 20000,
        ])->assertSessionHasNoErrors();
        $this->assertSame(15000, StoreContentSetting::shippingSettings()['flat_shipping_cost']);
    }

    public function test_payment_and_date_range_validation_reject_invalid_settings(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->patch(route('admin.settings.update'), [
            'section' => 'payment', 'enabled' => true, 'methods' => [], 'midtrans_channels' => [],
        ])->assertSessionHasErrors('methods');
        $this->patch(route('admin.settings.update'), [
            'section' => 'weekday_sale', 'enabled' => true, 'schedule_mode' => 'daterange', 'percent' => 10,
        ])->assertSessionHasErrors(['starts_at', 'ends_at']);
    }

    public function test_postal_code_shipping_rejects_and_filters_couriers_that_need_coordinates(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->patch(route('admin.settings.update'), [
            'section' => 'shipping', 'biteship_enabled' => true, 'couriers' => ['gojek'], 'flat_shipping_cost' => 0,
            'free_shipping_enabled' => false, 'free_shipping_threshold' => 0,
        ])->assertSessionHasErrors('couriers.0');
        StoreContentSetting::putValue('shipping_settings', ['couriers' => ['jne', 'gojek', 'grab', 'rara', 'borzo', 'lalamove', 'deliveree']]);
        $this->assertSame(['jne'], StoreContentSetting::shippingSettings()['couriers']);
    }

    public function test_homepage_banner_upload_uses_configured_disk_and_safe_links(): void
    {
        Storage::fake('public');
        config(['filesystems.content_disk' => 'public']);
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->post(route('admin.homepage.update'), [
            'section' => 'hero', 'hero_action' => 'save', 'hero_link' => '//untrusted.example',
            'hero_desktop_image' => UploadedFile::fake()->image('desktop.jpg'),
        ])->assertSessionHasErrors('hero_link');
        $this->post(route('admin.homepage.update'), [
            'section' => 'hero', 'hero_action' => 'save', 'hero_link' => '/shop',
            'hero_desktop_image' => UploadedFile::fake()->image('desktop.jpg'),
        ])->assertSessionHasNoErrors();
        $banner = StoreContentSetting::heroBanners()[0];
        Storage::disk('public')->assertExists($banner['desktop_image']);
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->where('storeContent.hero.0.link', '/shop'));
    }

    public function test_weekday_sale_and_popup_respect_jakarta_date_windows(): void
    {
        StoreContentSetting::putValue('weekday_sale', [
            'enabled' => true, 'schedule_mode' => 'daterange', 'starts_at' => '2026-11-23', 'ends_at' => '2026-11-23', 'percent' => 12.5,
        ]);
        $this->assertSame(12.5, StoreContentSetting::activeWeekdaySalePercent(CarbonImmutable::parse('2026-11-23 12:00', 'Asia/Jakarta')));
        $this->assertSame(0.0, StoreContentSetting::activeWeekdaySalePercent(CarbonImmutable::parse('2026-11-24 12:00', 'Asia/Jakarta')));
    }
}
