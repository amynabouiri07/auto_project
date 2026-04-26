<?php
// app/Models/ReponseUtilisateur.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReponseUtilisateur extends Model
{
    use HasFactory;

    protected $table = 'reponse_utilisateurs';
    protected $primaryKey = 'id_reponse';
    public $timestamps = false;

    protected $fillable = [
        'id_tentative',
        'id_question',
        'id_option_choisie',
        'date_reponse',
    ];

    protected $casts = [
        'date_reponse' => 'datetime',
    ];

    public function tentative()
    {
        return $this->belongsTo(Tentative::class, 'id_tentative', 'id_tentative');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'id_question', 'id_question');
    }

    public function optionChoisie()
    {
        return $this->belongsTo(OptionReponse::class, 'id_option_choisie', 'id_option');
    }
}