<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id', 'niveau', 'date_naissance', 'score_moyen',
    ];

    public function user()          { return $this->belongsTo(User::class); }
    public function enrollments()   { return $this->hasMany(Enrollment::class); }
    public function payments()      { return $this->hasMany(Payment::class); }
    public function subscriptions() { return $this->hasMany(UserSubscription::class); }
    public function quizAttempts()  { return $this->hasMany(QuizAttempt::class); }
    public function lessonProgress(){ return $this->hasMany(LessonProgress::class); }
    public function bookings()      { return $this->hasMany(Booking::class); }
    public function downloads()     { return $this->hasMany(Download::class); }

    public function hasActiveSubscription(): bool
    {
        return $this->subscriptions()
            ->where('status', 'active')
            ->where('end_date', '>=', now())
            ->exists();
    }
}
