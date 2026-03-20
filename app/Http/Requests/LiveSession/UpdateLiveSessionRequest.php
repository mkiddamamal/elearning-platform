<?php

namespace App\Http\Requests\LiveSession;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLiveSessionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'            => 'sometimes|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'sometimes|numeric|min:0',
            'session_date'     => 'sometimes|date|after:now',
            'duration_minutes' => 'sometimes|integer|min:15|max:480',
            'zoom_link'        => 'nullable|url|max:255',
            'max_participants' => 'sometimes|integer|min:1|max:500',
        ];
    }
}
