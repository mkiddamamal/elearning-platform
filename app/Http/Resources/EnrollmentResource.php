<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
{
    public function toArray($request): array
{
    return [
        'id'                 => $this->id,
        'enrolled_at'        => $this->enrolled_at,
        'completion_percent' => $this->completion_percent,
        // On formate le cours pour que React reçoive exactement ce qu'il attend
        'course'             => $this->whenLoaded('course', function() {
            return [
                'id'        => $this->course->id,
                'title'     => $this->course->title,
                'professor' => [
                    // Accès au nom via la relation professor -> user
                    'name' => $this->course->professor?->user?->name ?? 'Professeur inconnu',
                ],
            ];
        }),
    ];
}
}
