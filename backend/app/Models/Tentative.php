<?php
// app/Models/Tentative.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tentative extends Model
{
    use HasFactory;

    protected $table = 'tentatives';
    protected $primaryKey = 'id_tentative';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_quiz',
        'date_debut',
        'date_fin',
        'score_total',
        'temps_total_secondes',
        'statut',
        'numero_tentative',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin'   => 'datetime',
        'score_total' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'id_quiz', 'id_quiz');
    }

    public function reponses()
    {
        return $this->hasMany(ReponseUtilisateur::class, 'id_tentative', 'id_tentative');
    }

    public function historiqueLacunes()
    {
        return $this->hasMany(HistoriqueLacune::class, 'id_tentative', 'id_tentative');
    }
}