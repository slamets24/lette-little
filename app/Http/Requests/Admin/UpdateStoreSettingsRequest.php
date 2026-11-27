<?php

namespace App\Http\Requests\Admin;

use App\Models\StoreContentSetting;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateStoreSettingsRequest extends FormRequest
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
        return ['section' => ['required', Rule::in(['payment', 'bank_transfer', 'shipping', 'weekday_sale'])]] + match ($this->input('section')) {
            'payment' => [
                'enabled' => ['required', 'boolean'],
                'methods' => ['present', 'array'],
                'methods.*' => ['string', 'distinct', Rule::in(StoreContentSetting::PAYMENT_METHODS)],
                'midtrans_channels' => ['present', 'array'],
                'midtrans_channels.*' => ['string', 'distinct', Rule::in(StoreContentSetting::MIDTRANS_CHANNELS)],
            ],
            'bank_transfer' => [
                'bank' => ['required', 'string', 'max:50'],
                'account_name' => ['required', 'string', 'max:100'],
                'account_number' => ['required', 'string', 'max:50', 'regex:/^[0-9\s-]+$/'],
            ],
            'shipping' => [
                'biteship_enabled' => ['required', 'boolean'],
                'couriers' => ['present', 'array'],
                'couriers.*' => ['string', 'distinct', Rule::in(StoreContentSetting::availableCouriers())],
                'flat_shipping_cost' => ['required', 'integer', 'between:0,10000000'],
                'free_shipping_enabled' => ['required', 'boolean'],
                'free_shipping_threshold' => ['required', 'integer', 'between:0,100000000'],
                'free_shipping_max_subsidy' => ['nullable', 'integer', 'between:0,10000000'],
                'free_shipping_starts_at' => ['nullable', 'date_format:Y-m-d'],
                'free_shipping_ends_at' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:free_shipping_starts_at'],
            ],
            'weekday_sale' => [
                'enabled' => ['required', 'boolean'],
                'schedule_mode' => ['required', Rule::in(['weekday', 'daterange'])],
                'weekday' => ['required_if:schedule_mode,weekday', 'nullable', 'integer', 'between:1,7'],
                'starts_at' => ['required_if:schedule_mode,daterange', 'nullable', 'date_format:Y-m-d'],
                'ends_at' => ['required_if:schedule_mode,daterange', 'nullable', 'date_format:Y-m-d', 'after_or_equal:starts_at'],
                'percent' => ['required', 'numeric', 'between:0,100'],
            ],
            default => [],
        };
    }

    /** @return list<callable> */
    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($this->input('section') === 'payment') {
                if ($this->boolean('enabled') && $this->input('methods') === []) {
                    $validator->errors()->add('methods', 'Pilih minimal satu metode pembayaran.');
                }
                if (in_array('midtrans', (array) $this->input('methods', []), true) && $this->input('midtrans_channels') === []) {
                    $validator->errors()->add('midtrans_channels', 'Pilih minimal satu kanal Midtrans.');
                }
            }
            if ($this->input('section') === 'shipping' && $this->boolean('biteship_enabled') && $this->input('couriers') === []) {
                $validator->errors()->add('couriers', 'Pilih minimal satu kurir.');
            }
        }];
    }
}
