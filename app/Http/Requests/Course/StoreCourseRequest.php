<?php

namespace App\Http\Requests\Course;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'           => 'required|string|max:255',
            'description'     => 'nullable|string',
            'category_id'     => 'required|integer|exists:categories,id',
            'price'           => 'required|numeric|min:0',
            'is_downloadable' => 'boolean',
            'download_price'  => 'required_if:is_downloadable,true|nullable|numeric|min:0',
            'cover_image'     => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'              => 'Le titre du cours est obligatoire.',
            'category_id.required'        => 'La catégorie est obligatoire.',
            'category_id.exists'          => 'Catégorie introuvable.',
            'price.required'              => 'Le prix est obligatoire.',
            'price.min'                   => 'Le prix ne peut pas être négatif.',
            'download_price.required_if'  => 'Le prix de téléchargement est requis si le cours est téléchargeable.',
        ];
    }
}
