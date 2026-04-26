<?php
// app/Models/QuizValidation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizValidation extends Model
{
    use HasFactory;

    protected $table = 'quiz_validations';
    protected $primaryKey = 'id_validation';

    protected $fillable = [
        'id_quiz',
        'id_manager',
        'commentaire',
        'decision',
        'date_validation',
    ];

    protected $casts = [
        'date_validation' => 'datetime',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'id_quiz', 'id_quiz');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'id_manager', 'id_user');
    }
}