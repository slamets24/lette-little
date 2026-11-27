<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreShipmentRequest extends FormRequest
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
        return [
            'courier_code' => ['required', 'string', 'regex:/^[a-z_]+$/', 'max:40'],
            'courier_service_code' => ['required', 'string', 'regex:/^[a-zA-Z0-9_-]+$/', 'max:80'],
            'collection_method' => ['sometimes', 'in:pickup,drop_off'],
        ];
    }
}
