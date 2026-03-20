<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'        => $this->id,
            'name'      => $this->name,
            'email'     => $this->email,
            'avatar'    => $this->avatar,
            'role'      => $this->role,
            'is_active' => $this->is_active,
            'professor' => $this->whenLoaded('professor'),
            'student'   => $this->whenLoaded('student'),
            'created_at'=> $this->created_at,
        ];
    }
}
