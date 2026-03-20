<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class PaymentCallbackRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'transaction_ref' => 'required|string|exists:payments,transaction_ref',
            'status'          => 'required|in:success,failed',
            'amount'          => 'sometimes|numeric|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'transaction_ref.required' => 'La référence de transaction est obligatoire.',
            'transaction_ref.exists'   => 'Transaction introuvable.',
            'status.required'          => 'Le statut est obligatoire.',
            'status.in'               => 'Le statut doit être success ou failed.',
        ];
    }
}
