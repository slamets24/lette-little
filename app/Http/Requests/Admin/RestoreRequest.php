<?php

namespace App\Http\Requests\Admin;

use App\Services\RestoreService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RestoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isSuperAdmin() ?? false;
    }

    public function rules(): array
    {
        return ['type' => ['nullable', Rule::in(array_keys(RestoreService::TYPES))]];
    }
}
