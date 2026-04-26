<?php
// app/Models/NiveauCritere.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NiveauCritere extends Model
{
    use HasFactory;

    protected $table = 'niveau_criteres';
    protected $primaryKey = 'id_critere';
    public $timestamps = false;

    protected $fillable = [
        'id_specialite',
        'niveau',
        'score_min_requis',
        'nb_quiz_requis',
        'description',
    ];

    protected $casts = [
        'score_min_requis' => 'decimal:2',
    ];

    public function specialite()
    {
        return $this->belongsTo(Specialite::class, 'id_specialite', 'id_specialite');
    }
}