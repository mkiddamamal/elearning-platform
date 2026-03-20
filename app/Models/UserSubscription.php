<?php

namespace App\Models;

use App\Enums\SubscriptionStatus;
use Illuminate\Database\Eloquent\Model;

class UserSubscription extends Model
{
    protected $fillable = [
        'student_id', 'plan_id', 'start_date', 'end_date', 'status',
    ];

    protected $casts = [
        'status'     => SubscriptionStatus::class,
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function plan()    { return $this->belongsTo(SubscriptionPlan::class, 'plan_id'); }

    public function isExpired(): bool { return $this->end_date->isPast(); }

    public function daysRemaining(): int
    {
        return max(0, now()->diffInDays($this->end_date, false));
    }
}
