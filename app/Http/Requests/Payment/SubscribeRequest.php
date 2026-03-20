<?php

namespace App\Http\Requests\Payment;

use Illuminate\Foundation\Http\FormRequest;

class SubscribeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'plan_id' => 'required|integer|exists:subscription_plans,id',
        ];
    }

    public function messages(): array
    {
        return [
            'plan_id.required' => 'Le plan d\'abonnement est obligatoire.',
            'plan_id.exists'   => 'Plan d\'abonnement introuvable.',
        ];
    }
}
