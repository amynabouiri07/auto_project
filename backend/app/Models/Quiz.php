<?php
// app/Models/Quiz.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $table = 'quizzes';
    protected $primaryKey = 'id_quiz';

    protected $fillable = [
        'titre',
        'description',
        'difficulte',
        'duree_minutes',
        'nb_questions_min',
        'statut',
        'est_quiz_ia',
        'id_formation',
        'id_specialite',
        'created_by',
        'validated_by',
    ];

    protected $casts = [
        'est_quiz_ia' => 'boolean',
        'difficulte'  => 'integer',
    ];

    public function createur()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }

    public function validateur()
    {
        return $this->belongsTo(User::class, 'validated_by', 'id_user');
    }

    public function specialite()
    {
        return $this->belongsTo(Specialite::class, 'id_specialite', 'id_specialite');
    }

    public function formation()
    {
        return $this->belongsTo(Formation::class, 'id_formation', 'id_formation');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'id_quiz', 'id_quiz');
    }

    public function validations()
    {
        return $this->hasMany(QuizValidation::class, 'id_quiz', 'id_quiz');
    }

    public function tentatives()
    {
        return $this->hasMany(Tentative::class, 'id_quiz', 'id_quiz');
    }
}