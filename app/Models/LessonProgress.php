<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonProgress extends Model
{
    protected $fillable = [
        'student_id', 'lesson_id', 'course_id',
        'is_completed', 'completed_at', 'watch_time_sec',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function lesson()  { return $this->belongsTo(Lesson::class); }
    public function course()  { return $this->belongsTo(Course::class); }
}
