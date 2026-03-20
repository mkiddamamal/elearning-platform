<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ValidateLiveSessionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'status' => 'required|in:approved,cancelled',
            'reason' => 'required_if:status,cancelled|nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required'     => 'Le statut est obligatoire.',
            'status.in'          => 'Le statut doit être approved ou cancelled.',
            'reason.required_if' => 'Un motif est requis en cas d\'annulation.',
        ];
    }
}
