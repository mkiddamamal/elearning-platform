<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'description'      => $this->description,
            'cover_image'      => $this->cover_image,
            'price'            => $this->price,
            'is_downloadable'  => $this->is_downloadable,
            'download_price'   => $this->download_price,
            'status'           => $this->status,
            'enrollments_count'=> $this->enrollments_count ?? null,
            'category'         => $this->whenLoaded('category'),
            'professor'        => $this->whenLoaded('professor'),
            'lessons'          => LessonResource::collection($this->whenLoaded('lessons')),
            'created_at'       => $this->created_at,
        ];
    }
}
