<?php

namespace App\Http\Requests;

use App\Services\PaymentProofService;
use Illuminate\Foundation\Http\FormRequest;

class StorePaymentProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app(PaymentProofService::class)->canAccess($this, $this->route('order'));
    }

    public function rules(): array
    {
        return ['proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120']];
    }
}
