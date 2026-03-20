<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'avatar', 'is_active', 'role',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'role'      => UserRole::class,
        'is_active' => 'boolean',
    ];

    public function professor(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Professor::class);
    }

    public function student(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function isAdmin(): bool     { return $this->role === UserRole::Admin; }
    public function isProfessor(): bool { return $this->role === UserRole::Professor; }
    public function isStudent(): bool   { return $this->role === UserRole::Student; }
}
