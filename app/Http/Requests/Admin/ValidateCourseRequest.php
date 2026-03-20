<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ValidateCourseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'status' => 'required|in:approved,rejected',
            'reason' => 'required_if:status,rejected|nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required'       => 'Le statut est obligatoire.',
            'status.in'            => 'Le statut doit être approved ou rejected.',
            'reason.required_if'   => 'Un motif est requis en cas de refus.',
        ];
    }
}
