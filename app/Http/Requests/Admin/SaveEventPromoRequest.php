<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveEventPromoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'is_active' => ['required', 'boolean'],
            'schedule_mode' => ['required', Rule::in(['always', 'weekday', 'daterange'])],
            'weekday' => ['nullable', 'required_if:schedule_mode,weekday', 'integer', 'between:1,7'],
            'starts_at' => ['nullable', 'required_if:schedule_mode,daterange', 'date_format:Y-m-d'],
            'ends_at' => ['nullable', 'required_if:schedule_mode,daterange', 'date_format:Y-m-d', Rule::when($this->filled('starts_at'), ['after_or_equal:starts_at'])],
            'discount_enabled' => ['required', 'boolean'],
            'discount_percent' => ['required', 'numeric', 'between:0,100'],
            'discount_scope' => ['required', Rule::in(['all', 'products'])],
            'selected_product_ids' => [Rule::requiredIf($this->boolean('discount_enabled') && $this->input('discount_scope') === 'products'), 'nullable', 'array', 'max:500'],
            'selected_product_ids.*' => ['integer', 'distinct', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'popup_enabled' => ['required', 'boolean'],
            'popup_title' => ['nullable', 'required_if:popup_enabled,true', 'string', 'max:120'],
            'popup_subtitle' => ['nullable', 'string', 'max:500'],
            'popup_cta_text' => ['nullable', 'required_if:popup_enabled,true', 'string', 'max:60'],
            'popup_cta_url' => ['nullable', 'required_if:popup_enabled,true', 'string', 'max:255', 'regex:#^(https?://|/(?!/))#i'],
            'popup_image' => ['nullable', Rule::requiredIf($this->boolean('popup_enabled') && ! $this->route('eventPromo')?->popup_image), 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }
}
