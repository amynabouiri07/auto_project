<?php
// app/Models/Recommandation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recommandation extends Model
{
    use HasFactory;

    protected $table = 'recommandations';
    protected $primaryKey = 'id_recommandation';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_competence',
        'taux_reussite',
        'suggestion',
        'id_quiz_ia',
        'date_creation',
    ];

    protected $casts = [
        'taux_reussite' => 'decimal:2',
        'date_creation' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function competence()
    {
        return $this->belongsTo(Competence::class, 'id_competence', 'id_competence');
    }

    public function quizIa()
    {
        return $this->belongsTo(Quiz::class, 'id_quiz_ia', 'id_quiz');
    }
}