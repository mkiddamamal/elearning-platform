<?php

namespace App\Http\Requests\Lesson;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'            => 'required|string|max:255',
            'type'             => 'required|in:video,pdf,text',
            'content_url'      => 'nullable|string|max:255',
            'order_index'      => 'required|integer|min:0',
            'duration_minutes' => 'nullable|integer|min:0',
            'is_free_preview'  => 'boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'       => 'Le titre de la leçon est obligatoire.',
            'type.required'        => 'Le type de leçon est obligatoire.',
            'type.in'              => 'Le type doit être video, pdf ou text.',
            'order_index.required' => 'L\'ordre de la leçon est obligatoire.',
            'order_index.min'      => 'L\'ordre doit être un nombre positif.',
        ];
    }
}
