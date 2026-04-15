<?php

namespace App\Models;

use App\Enums\CourseStatus;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'professor_id', 'category_id', 'title', 'description',
        'cover_image', 'price', 'status', // Champs supprimés ici
    ];

    protected $casts = [
        'status' => CourseStatus::class,
        'price'  => 'decimal:2',
    ];

    public function professor()   { return $this->belongsTo(Professor::class); }
    public function category()    { return $this->belongsTo(Category::class); }
    public function lessons()     { return $this->hasMany(Lesson::class)->orderBy('order_index'); }
    public function quizzes()     { return $this->hasMany(Quiz::class); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }

    public function isApproved(): bool
    {
        return $this->status === CourseStatus::Approved;
    }

    public function getEnrollmentCount(): int
    {
        return $this->enrollments()->count();
    }
}