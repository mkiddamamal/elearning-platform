<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'           => 'sometimes|string|max:255',
            'description'     => 'nullable|string',
            'category_id'     => 'sometimes|integer|exists:categories,id',
            'price'           => 'sometimes|numeric|min:0',
            'is_downloadable' => 'boolean',
            'download_price'  => 'nullable|numeric|min:0',
            'cover_image'     => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.exists' => 'Catégorie introuvable.',
            'price.min'          => 'Le prix ne peut pas être négatif.',
        ];
    }
}
