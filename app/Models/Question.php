<?php

namespace App\Models;

use App\Enums\QuestionType;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['quiz_id', 'text', 'type', 'points', 'order_index'];

    protected $casts = ['type' => QuestionType::class];

    public function quiz()    { return $this->belongsTo(Quiz::class); }
    public function answers() { return $this->hasMany(Answer::class)->orderBy('order_index'); }
}
