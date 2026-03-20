<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class EnrollmentResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'                 => $this->id,
            'course'             => $this->whenLoaded('course'),
            'enrolled_at'        => $this->enrolled_at,
            'completion_percent' => $this->completion_percent,
            'last_accessed_at'   => $this->last_accessed_at,
        ];
    }
}
