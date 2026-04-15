<?php

namespace App\Models;

use App\Enums\LessonType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    protected $fillable = [
        'course_id', 'title', 'type', 'content_url',
        'order_index', 'duration_minutes', 'is_free_preview',
        'is_downloadable', 'download_price', // Nouveaux champs ajoutés
    ];

    protected $casts = [
        'type'            => LessonType::class,
        'is_free_preview' => 'boolean',
        'is_downloadable' => 'boolean', // Cast ajouté
        'download_price'  => 'decimal:2', // Cast ajouté
    ];

    public function course()   { return $this->belongsTo(Course::class); }
    public function progress() { return $this->hasMany(LessonProgress::class); }

    /**
     * Une leçon peut avoir plusieurs enregistrements de téléchargement (un par étudiant/achat)
     */
    public function downloads(): HasMany
    {
        return $this->hasMany(Download::class);
    }
}