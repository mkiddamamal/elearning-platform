<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'live_session_id' => 'required|integer|exists:live_sessions,id',
        ];
    }

    public function messages(): array
    {
        return [
            'live_session_id.required' => 'La séance est obligatoire.',
            'live_session_id.exists'   => 'Séance introuvable.',
        ];
    }
}
