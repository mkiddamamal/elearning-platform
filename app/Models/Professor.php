<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Professor extends Model
{
    protected $fillable = [
        'user_id', 'bio', 'speciality', 'taux_commission', 'total_revenue', 'is_verified',
    ];

    protected $casts = ['is_verified' => 'boolean'];

    public function user()         { return $this->belongsTo(User::class); }
    public function courses()      { return $this->hasMany(Course::class); }
    public function liveSessions() { return $this->hasMany(LiveSession::class); }
    public function revenueShares(){ return $this->hasMany(RevenueShare::class); }
}
