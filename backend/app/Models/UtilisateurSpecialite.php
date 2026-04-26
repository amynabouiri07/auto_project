<?php
// app/Models/UtilisateurSpecialite.php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class UtilisateurSpecialite extends Pivot
{
    protected $table = 'utilisateur_specialites';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_specialite',
        'niveau_actuel',
        'progression_pourcentage',
        'date_inscription',
    ];

    protected $casts = [
        'progression_pourcentage' => 'decimal:2',
        'date_inscription'       => 'datetime',
    ];
}