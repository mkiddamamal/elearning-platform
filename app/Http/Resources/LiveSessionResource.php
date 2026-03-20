<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LiveSessionResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'description'      => $this->description,
            'price'            => $this->price,
            'session_date'     => $this->session_date,
            'duration_minutes' => $this->duration_minutes,
            'max_participants' => $this->max_participants,
            'status'           => $this->status,
            'zoom_link'        => $this->when(
                optional($request->user())->isStudent(),
                $this->zoom_link
            ),
            'professor'        => $this->whenLoaded('professor'),
            'bookings_count'   => $this->bookings_count ?? null,
        ];
    }
}
