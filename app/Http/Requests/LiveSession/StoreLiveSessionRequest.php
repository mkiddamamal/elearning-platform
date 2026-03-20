<?php

namespace App\Http\Requests\LiveSession;

use Illuminate\Foundation\Http\FormRequest;

class StoreLiveSessionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'            => 'required|string|max:255',
            'description'      => 'nullable|string',
            'price'            => 'required|numeric|min:0',
            'session_date'     => 'required|date|after:now',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'zoom_link'        => 'nullable|url|max:255',
            'max_participants' => 'required|integer|min:1|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'            => 'Le titre de la séance est obligatoire.',
            'price.required'            => 'Le prix est obligatoire.',
            'price.min'                 => 'Le prix ne peut pas être négatif.',
            'session_date.required'     => 'La date de la séance est obligatoire.',
            'session_date.after'        => 'La séance doit être programmée dans le futur.',
            'duration_minutes.required' => 'La durée est obligatoire.',
            'duration_minutes.min'      => 'La durée minimale est de 15 minutes.',
            'duration_minutes.max'      => 'La durée maximale est de 8 heures.',
            'zoom_link.url'             => 'Le lien Zoom doit être une URL valide.',
            'max_participants.required' => 'Le nombre maximum de participants est obligatoire.',
            'max_participants.min'      => 'Il faut au moins 1 participant.',
        ];
    }
}
