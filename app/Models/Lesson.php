<?php

namespace App\Models;

use App\Enums\LessonType;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    protected $fillable = [
        'course_id', 'title', 'type', 'content_url',
        'order_index', 'duration_minutes', 'is_free_preview',
    ];

    protected $casts = [
        'type'            => LessonType::class,
        'is_free_preview' => 'boolean',
    ];

    public function course()   { return $this->belongsTo(Course::class); }
    public function progress() { return $this->hasMany(LessonProgress::class); }
}
