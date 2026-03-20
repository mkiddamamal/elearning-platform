<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'student_id', 'live_session_id', 'payment_id',
        'status', 'reminder_sent', 'booked_at',
    ];

    protected $casts = [
        'status'        => BookingStatus::class,
        'reminder_sent' => 'boolean',
        'booked_at'     => 'datetime',
    ];

    public function student()     { return $this->belongsTo(Student::class); }
    public function liveSession() { return $this->belongsTo(LiveSession::class); }
    public function payment()     { return $this->belongsTo(Payment::class); }
}
