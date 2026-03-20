<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLessonProgressRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'watch_time_sec' => 'required|integer|min:0',
            'is_completed'   => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'watch_time_sec.required' => 'Le temps de visionnage est obligatoire.',
            'watch_time_sec.min'      => 'Le temps de visionnage ne peut pas être négatif.',
            'is_completed.required'   => 'Précisez si la leçon est complétée.',
        ];
    }
}
