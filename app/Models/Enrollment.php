<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id', 'course_id', 'enrolled_at', 'completion_percent', 'last_accessed_at',
    ];

    protected $casts = [
        'completion_percent' => 'decimal:2',
        'enrolled_at'        => 'datetime',
        'last_accessed_at'   => 'datetime',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function course()  { return $this->belongsTo(Course::class); }
}
