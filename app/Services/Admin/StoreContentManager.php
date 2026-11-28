<?php

namespace App\Services\Admin;

use App\Models\EventPromo;
use App\Models\StoreContentSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class StoreContentManager
{
    /** @param array<string, mixed> $data */
    public function saveSettings(array $data): void
    {
        $section = $data['section'];
        $data = Arr::except($data, 'section');
        if ($section === 'bank_transfer') {
            $data['account_number'] = preg_replace('/\s+/', '', $data['account_number']);
        }
        StoreContentSetting::putValue($section === 'weekday_sale' ? $section : $section.'_settings', $data);
    }

    /** @return array<string, mixed> */
    public function admin(): array
    {
        return [
            'hero' => StoreContentSetting::heroBanners(),
            'featuredProductIds' => StoreContentSetting::value('featured_product_ids', []),
            'socialLinks' => StoreContentSetting::value('social_links', [['name' => 'Instagram', 'url' => 'https://instagram.com/lettelittle.id']]),
            'whatsappNumber' => StoreContentSetting::value('whatsapp_number', config('services.whatsapp.number')),
            'promoPopup' => StoreContentSetting::promoPopupSettings(),
        ];
    }

    /** @return array<string, mixed> */
    public function storefront(?EventPromo $event = null): array
    {
        $data = $this->admin();
        $data['hero'] = array_map(fn (array $banner) => $banner + [
            'desktop_url' => $this->url($banner['desktop_image'] ?? null, $banner['disk'] ?? null),
            'mobile_url' => $this->url($banner['mobile_image'] ?? $banner['desktop_image'] ?? null, $banner['disk'] ?? null),
        ], $data['hero']);
        $popup = StoreContentSetting::promoPopup();
        $data['promoPopup'] = $popup ? $popup + ['image_url' => $this->url($popup['image'], $popup['disk'] ?? null)] : null;
        $event = func_num_args() > 0 ? $event : EventPromo::activeEvent();
        if ($event?->popup_enabled && $event->popup_image) {
            $data['promoPopup'] = [
                'title' => $event->popup_title,
                'subtitle' => $event->popup_subtitle,
                'cta_text' => $event->popup_cta_text,
                'cta_url' => $event->popup_cta_url,
                'image_url' => $this->url($event->popup_image, config('filesystems.image_disk')),
                'version' => $event->id.'-'.$event->popup_version,
            ];
        }

        return $data;
    }

    /** @param array<string, mixed> $data */
    public function saveHomepage(array $data): void
    {
        match ($data['section']) {
            'hero' => $this->saveHero($data),
            'featured_products' => StoreContentSetting::putValue('featured_product_ids', $data['featured_product_ids']),
            'social_media' => $this->saveSocial($data),
            'promo_popup' => $this->savePopup($data),
        };
    }

    /** @param array<string, mixed> $data */
    private function saveSocial(array $data): void
    {
        StoreContentSetting::putValue('social_links', $data['social_links']);
        StoreContentSetting::putValue('whatsapp_number', $data['whatsapp_number']);
    }

    /** @param array<string, mixed> $data */
    private function saveHero(array $data): void
    {
        $banners = collect(StoreContentSetting::heroBanners())->keyBy('id');
        $id = $data['hero_id'] ?? (string) Str::uuid();
        if ($data['hero_action'] === 'delete') {
            $banner = $banners->pull($id);
            StoreContentSetting::putValue('hero', $banners->values()->all());
            $this->deleteImages($banner ?? []);

            return;
        }
        if ($data['hero_action'] === 'reorder') {
            $ids = array_unique([...$data['hero_order'], ...$banners->keys()->all()]);
            StoreContentSetting::putValue('hero', collect($ids)->map(fn (string $key) => $banners[$key])->values()->all());

            return;
        }
        $existing = $banners->get($id, []);
        $banner = array_replace(['id' => $id, 'desktop_image' => null, 'mobile_image' => null, 'disk' => config('filesystems.content_disk')], $existing);
        $banner['link'] = $data['hero_link'] ?? null;
        foreach (['desktop', 'mobile'] as $size) {
            if (isset($data['hero_'.$size.'_image'])) {
                $banner[$size.'_image'] = $this->upload($data['hero_'.$size.'_image'], $banner['disk']);
            }
        }
        $banners->put($id, $banner);
        StoreContentSetting::putValue('hero', $banners->values()->all());
        foreach (['desktop_image', 'mobile_image'] as $key) {
            if (! empty($existing[$key]) && $existing[$key] !== $banner[$key]) {
                Storage::disk($existing['disk'] ?? config('filesystems.content_disk'))->delete($existing[$key]);
            }
        }
    }

    /** @param array<string, mixed> $data */
    private function savePopup(array $data): void
    {
        $existing = StoreContentSetting::promoPopupSettings();
        $popup = array_replace($existing, Arr::except($data, ['section', 'image']));
        $popup['disk'] = $existing['disk'] ?? config('filesystems.content_disk');
        if (isset($data['image'])) {
            $popup['image'] = $this->upload($data['image'], $popup['disk']);
        }
        $popup['version'] = (int) $existing['version'] + 1;
        StoreContentSetting::putValue('promo_popup', $popup);
        if ($existing['image'] && $existing['image'] !== $popup['image']) {
            Storage::disk($existing['disk'] ?? config('filesystems.content_disk'))->delete($existing['image']);
        }
    }

    private function upload(UploadedFile $image, string $disk): string
    {
        $path = $image->store('store-content', $disk);
        if ($path === false) {
            throw ValidationException::withMessages(['image' => 'Gambar gagal disimpan. Periksa penyimpanan toko.']);
        }

        return $path;
    }

    /** @param array<string, mixed> $banner */
    private function deleteImages(array $banner): void
    {
        foreach (['desktop_image', 'mobile_image'] as $key) {
            if (! empty($banner[$key])) {
                Storage::disk($banner['disk'] ?? config('filesystems.content_disk'))->delete($banner[$key]);
            }
        }
    }

    private function url(?string $path, ?string $disk): ?string
    {
        if (! $path) {
            return null;
        }
        $storage = Storage::disk($disk ?? config('filesystems.content_disk'));

        return ($disk ?? config('filesystems.content_disk')) === 's3' ? $storage->temporaryUrl($path, now()->addHour()) : $storage->url($path);
    }
}
