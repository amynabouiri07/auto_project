<?php
// app/Models/FormateurSpecialite.php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class FormateurSpecialite extends Pivot
{
    protected $table = 'formateur_specialites';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_formateur',
        'id_specialite',
        'nbr_quiz',
    ];
}