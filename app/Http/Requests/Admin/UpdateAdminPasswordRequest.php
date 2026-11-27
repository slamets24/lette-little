<?php

namespace App\Http\Requests\Admin;

use App\Concerns\PasswordValidationRules;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminPasswordRequest extends FormRequest
{
    use PasswordValidationRules;

    public function authorize(): bool
    {
        $target = $this->route('user');

        return $this->user()?->isSuperAdmin() && $target?->isAdmin() && ! $target?->isSuperAdmin();
    }

    public function rules(): array
    {
        return ['password' => $this->passwordRules()];
    }
}
