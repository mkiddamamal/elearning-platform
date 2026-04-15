<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'student_id', 'lesson_id', 'payment_id',
        'secure_token', 'max_downloads', 'expires_at', 'downloaded_at',
    ];

    protected $casts = [
        'expires_at'     => 'datetime',
        'downloaded_at'  => 'datetime',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function lesson() { return $this->belongsTo(Lesson::class);}
    public function payment() { return $this->belongsTo(Payment::class); }

    public function isExpired(): bool { return $this->expires_at->isPast(); }
}
