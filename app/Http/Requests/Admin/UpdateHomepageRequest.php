<?php

namespace App\Http\Requests\Admin;

use App\Models\StoreContentSetting;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateHomepageRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $link = ['nullable', 'string', 'max:255', 'regex:#^(https?://|/(?!/))#i'];

        return ['section' => ['required', Rule::in(['hero', 'featured_products', 'social_media', 'promo_popup'])]] + match ($this->input('section')) {
            'hero' => [
                'hero_action' => ['required', Rule::in(['save', 'delete', 'reorder'])],
                'hero_id' => ['required_if:hero_action,delete', 'nullable', 'string', Rule::in(array_column(StoreContentSetting::heroBanners(), 'id'))],
                'hero_link' => $link,
                'hero_desktop_image' => ['nullable', Rule::requiredIf($this->input('hero_action') === 'save' && ! $this->input('hero_id')), 'image', 'max:4096'],
                'hero_mobile_image' => ['nullable', 'image', 'max:4096'],
                'hero_order' => ['required_if:hero_action,reorder', 'array'],
                'hero_order.*' => ['string', 'distinct', Rule::in(array_column(StoreContentSetting::heroBanners(), 'id'))],
            ],
            'featured_products' => [
                'featured_product_ids' => ['present', 'array', 'max:20'],
                'featured_product_ids.*' => ['integer', 'distinct', Rule::exists('products', 'id')->where('is_active', true)],
            ],
            'social_media' => [
                'whatsapp_number' => ['required', 'string', 'regex:/^[1-9][0-9]{7,14}$/D'],
                'social_links' => ['present', 'array', 'max:10'],
                'social_links.*.name' => ['required', 'string', 'max:50'],
                'social_links.*.url' => ['required', 'url:http,https', 'max:255'],
            ],
            'promo_popup' => [
                'enabled' => ['required', 'boolean'],
                'schedule_mode' => ['required', Rule::in(['always', 'weekday', 'daterange'])],
                'weekday' => ['required_if:schedule_mode,weekday', 'nullable', 'integer', 'between:1,7'],
                'starts_at' => ['required_if:schedule_mode,daterange', 'nullable', 'date_format:Y-m-d'],
                'ends_at' => ['required_if:schedule_mode,daterange', 'nullable', 'date_format:Y-m-d', 'after_or_equal:starts_at'],
                'title' => ['required', 'string', 'max:120'],
                'subtitle' => ['nullable', 'string', 'max:255'],
                'cta_text' => ['required', 'string', 'max:60'],
                'cta_url' => ['required', ...$link],
                'image' => ['nullable', Rule::requiredIf($this->boolean('enabled') && ! StoreContentSetting::promoPopupSettings()['image']), 'image', 'max:4096'],
            ],
            default => [],
        };
    }
}
