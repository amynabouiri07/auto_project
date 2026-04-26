<?php
// app/Models/Question.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $table = 'questions';
    protected $primaryKey = 'id_question';

    protected $fillable = [
        'id_quiz',
        'id_competence',
        'enonce',
        'type',
        'difficulte',
        'poids_pourcentage',
        'ordre',
    ];

    protected $casts = [
        'poids_pourcentage' => 'decimal:2',
        'difficulte'        => 'integer',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'id_quiz', 'id_quiz');
    }

    public function competence()
    {
        return $this->belongsTo(Competence::class, 'id_competence', 'id_competence');
    }

    public function options()
    {
        return $this->hasMany(OptionReponse::class, 'id_question', 'id_question');
    }

    public function reponses()
    {
        return $this->hasMany(ReponseUtilisateur::class, 'id_question', 'id_question');
    }
}