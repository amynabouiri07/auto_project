<?php
// app/Models/Specialite.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialite extends Model
{
    use HasFactory;

    protected $table = 'specialites';
    protected $primaryKey = 'id_specialite';

    protected $fillable = [
        'nom',
        'description',
        'niveaux_max',
    ];

    public function competences()
    {
        return $this->hasMany(Competence::class, 'id_specialite', 'id_specialite');
    }

    public function formations()
    {
        return $this->hasMany(Formation::class, 'id_specialite', 'id_specialite');
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'id_specialite', 'id_specialite');
    }

    public function utilisateurs()
    {
        return $this->belongsToMany(User::class, 'utilisateur_specialites', 'id_specialite', 'id_user')
                    ->withPivot('niveau_actuel', 'progression_pourcentage', 'date_inscription');
    }

    public function formateurs()
    {
        return $this->belongsToMany(User::class, 'formateur_specialites', 'id_specialite', 'id_formateur')
                    ->withPivot('nbr_quiz');
    }

    public function niveauCriteres()
    {
        return $this->hasMany(NiveauCritere::class, 'id_specialite', 'id_specialite');
    }

    public function certificats()
    {
        return $this->hasMany(Certificat::class, 'id_specialite', 'id_specialite');
    }
}