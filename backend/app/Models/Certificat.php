<?php
// app/Models/Certificat.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificat extends Model
{
    use HasFactory;

    protected $table = 'certificats';
    protected $primaryKey = 'id_certificat';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_specialite',
        'niveau',
        'reference',
        'score_moyen',
        'date_obtention',
        'statut',
    ];

    protected $casts = [
        'score_moyen'     => 'decimal:2',
        'date_obtention'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function specialite()
    {
        return $this->belongsTo(Specialite::class, 'id_specialite', 'id_specialite');
    }
}