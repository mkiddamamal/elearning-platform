<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Enums\PaymentType;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'student_id', 'amount', 'type', 'status',
        'transaction_ref', 'course_id', 'subscription_id', 'date',
    ];

    protected $casts = [
        'type'   => PaymentType::class,
        'status' => PaymentStatus::class,
        'amount' => 'decimal:2',
        'date'   => 'datetime',
    ];

    public function student()      { return $this->belongsTo(Student::class); }
    public function course()       { return $this->belongsTo(Course::class); }
    public function subscription() { return $this->belongsTo(UserSubscription::class, 'subscription_id'); }
    public function revenueShare() { return $this->hasOne(RevenueShare::class); }
    public function booking()      { return $this->hasOne(Booking::class); }
    public function download()     { return $this->hasOne(Download::class); }

    public function isSuccessful(): bool
    {
        return $this->status === PaymentStatus::Success;
    }
}
