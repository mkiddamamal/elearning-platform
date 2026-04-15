<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
        'speciality',
        'taux_commission',
        'total_revenue',
        'is_verified',
        'cv_path',
        'diploma_path',
        'certificate_path',
        'profile_photo',
        'linkedin_url',
        'rejection_reason',
        'verification_status',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    // ✅ Statut lisible
    public function isPending()  { return $this->verification_status === 'pending'; }
    public function isApproved() { return $this->verification_status === 'approved'; }
    public function isRejected() { return $this->verification_status === 'rejected'; }

    public function user()          { return $this->belongsTo(User::class); }
    public function courses()       { return $this->hasMany(Course::class); }
    public function liveSessions()  { return $this->hasMany(LiveSession::class); }
    public function revenueShares() { return $this->hasMany(RevenueShare::class); }
}