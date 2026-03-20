<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'student_id', 'quiz_id', 'score', 'total_points',
        'is_passed', 'answers_json', 'attempted_at',
    ];

    protected $casts = [
        'is_passed'    => 'boolean',
        'answers_json' => 'array',
        'attempted_at' => 'datetime',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function quiz()    { return $this->belongsTo(Quiz::class); }
}
