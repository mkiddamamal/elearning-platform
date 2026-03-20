<?php

namespace App\Http\Requests\Quiz;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuizAttemptRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'answers'   => 'required|array|min:1',
            'answers.*' => 'required|integer|exists:answers,id',
        ];
    }

    public function messages(): array
    {
        return [
            'answers.required'   => 'Vous devez soumettre au moins une réponse.',
            'answers.*.exists'   => 'Une réponse sélectionnée est invalide.',
        ];
    }
}
