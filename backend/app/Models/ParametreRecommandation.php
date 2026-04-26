<?php
// app/Models/ParametreRecommandation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParametreRecommandation extends Model
{
    use HasFactory;

    protected $table = 'parametre_recommandations';
    protected $primaryKey = 'id_parametre';

    protected $fillable = [
        'seuil_reussite_quiz',
        'seuil_lacune_competence',
        'pct_question_lacune',
        'pct_question_validation',
        'nb_min_question_ia',
        'nb_max_question_ia',
        'retour_niveau_inferieur',
    ];

    protected $casts = [
        'seuil_reussite_quiz'     => 'decimal:2',
        'seuil_lacune_competence' => 'decimal:2',
        'retour_niveau_inferieur' => 'boolean',
    ];
}