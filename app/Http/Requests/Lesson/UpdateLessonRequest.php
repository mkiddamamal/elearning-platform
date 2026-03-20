<?php

namespace App\Http\Requests\Lesson;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLessonRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'            => 'sometimes|string|max:255',
            'type'             => 'sometimes|in:video,pdf,text',
            'content_url'      => 'nullable|string|max:255',
            'order_index'      => 'sometimes|integer|min:0',
            'duration_minutes' => 'nullable|integer|min:0',
            'is_free_preview'  => 'boolean',
        ];
    }
}
