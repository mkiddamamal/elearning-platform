<?php

namespace App\Models;

use App\Enums\LiveSessionStatus;
use Illuminate\Database\Eloquent\Model;

class LiveSession extends Model
{
    protected $fillable = [
        'professor_id', 'title', 'description', 'price',
        'session_date', 'duration_minutes', 'zoom_link',
        'max_participants', 'status',
    ];

    protected $casts = [
        'status'       => LiveSessionStatus::class,
        'session_date' => 'datetime',
        'price'        => 'decimal:2',
    ];

    public function professor() { return $this->belongsTo(Professor::class); }
    public function bookings()  { return $this->hasMany(Booking::class); }

    public function isFull(): bool
    {
        return $this->bookings()->where('status', 'confirmed')->count() >= $this->max_participants;
    }
}
