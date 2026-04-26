<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_question';
    protected $fillable = [
        'id_quiz',
        'enonce',
        'type',
        'points',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'id_quiz', 'id_quiz');
    }

    public function answers()
    {
        return $this->hasMany(Answer::class, 'id_question', 'id_question');
    }
}
