<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SavePromoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['bxgy', 'bundle'])],
            'is_active' => ['required', 'boolean'],
            'scope' => ['required', Rule::in(['all', 'products', 'categories'])],
            'buy_qty' => ['nullable', 'required_if:type,bxgy', 'integer', 'min:1', 'max:100'],
            'free_qty' => ['nullable', 'required_if:type,bxgy', 'integer', 'min:1', 'max:100'],
            'free_pick' => ['required', Rule::in(['cheapest', 'same_sku'])],
            'min_unit_price' => ['nullable', 'integer', 'min:0', 'max:999999999'],
            'package_price' => ['nullable', 'required_if:type,bundle', 'integer', 'min:0', 'max:999999999'],
            'target_ids' => [Rule::requiredIf($this->input('type') === 'bxgy' && $this->input('scope') !== 'all'), 'nullable', 'array', 'max:500'],
            'target_ids.*' => ['integer', 'distinct', Rule::exists($this->input('scope') === 'categories' ? 'categories' : 'products', 'id')->whereNull('deleted_at')],
            'components' => ['required_if:type,bundle', 'nullable', 'array', 'min:1', 'max:50'],
            'components.*.product_id' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'components.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ];
    }
}
