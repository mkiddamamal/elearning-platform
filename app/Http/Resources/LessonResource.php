<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LessonResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id'               => $this->id,
            'title'            => $this->title,
            'type'             => $this->type,
            'order_index'      => $this->order_index,
            'duration_minutes' => $this->duration_minutes,
            'is_free_preview'  => $this->is_free_preview,
            'content_url'      => $this->when(
                $this->is_free_preview || optional($request->user()?->student)->enrollments()
                    ?->where('course_id', $this->course_id)->exists(),
                $this->content_url
            ),
        ];
    }
}
