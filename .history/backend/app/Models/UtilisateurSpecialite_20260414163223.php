<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UtilisateurSpecialite extends Model
{
    use HasFactory;

    protected $table = 'utilisateur_specialites';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_specialite',
        'niveau_actuel',
        'progression_pourcentage',
        'date_inscription',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function specialite()
    {
        return $this->belongsTo(Specialite::class, 'id_specialite', 'id_specialite');
    }
}
