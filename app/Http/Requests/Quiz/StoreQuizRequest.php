<?php

namespace App\Http\Requests\Quiz;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuizRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'                            => 'required|string|max:255',
            'description'                      => 'nullable|string',
            'pass_score'                       => 'required|integer|min:0|max:100',

            'questions'                        => 'required|array|min:1',
            'questions.*.text'                 => 'required|string',
            'questions.*.type'                 => 'required|in:qcm,vrai_faux',
            'questions.*.points'               => 'required|integer|min:1',
            'questions.*.order_index'          => 'required|integer|min:0',

            'questions.*.answers'              => 'required|array|min:2',
            'questions.*.answers.*.text'       => 'required|string',
            'questions.*.answers.*.is_correct' => 'required|boolean',
            'questions.*.answers.*.order_index'=> 'sometimes|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'                       => 'Le titre du quiz est obligatoire.',
            'pass_score.required'                  => 'Le seuil de réussite est obligatoire.',
            'pass_score.max'                       => 'Le seuil de réussite ne peut pas dépasser 100%.',
            'questions.required'                   => 'Le quiz doit contenir au moins une question.',
            'questions.*.text.required'             => 'Le texte de chaque question est obligatoire.',
            'questions.*.type.in'                  => 'Le type doit être qcm ou vrai_faux.',
            'questions.*.answers.required'          => 'Chaque question doit avoir au moins 2 réponses.',
            'questions.*.answers.*.text.required'   => 'Le texte de chaque réponse est obligatoire.',
            'questions.*.answers.*.is_correct.required' => 'Précisez si la réponse est correcte.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            foreach ($this->questions ?? [] as $i => $question) {
                $hasCorrect = collect($question['answers'] ?? [])->contains('is_correct', true);
                if (!$hasCorrect) {
                    $validator->errors()->add(
                        "questions.$i.answers",
                        "La question " . ($i + 1) . " doit avoir au moins une réponse correcte."
                    );
                }
            }
        });
    }
}
