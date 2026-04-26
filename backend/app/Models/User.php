<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'mot_de_passe',
        'role',
        'statut',
    ];

    protected $hidden = [
        'mot_de_passe',
    ];

    protected $casts = [
        'role'   => 'string',
        'statut' => 'string',
    ];

    // Override pour utiliser mot_de_passe au lieu de password
    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    // ---- Relations (inchangées) ----

    public function quizzesCreated()
    {
        return $this->hasMany(Quiz::class, 'created_by', 'id_user');
    }

    public function quizzesValidated()
    {
        return $this->hasMany(Quiz::class, 'validated_by', 'id_user');
    }

    public function quizValidations()
    {
        return $this->hasMany(QuizValidation::class, 'id_manager', 'id_user');
    }

    public function tentatives()
    {
        return $this->hasMany(Tentative::class, 'id_user', 'id_user');
    }

    public function certificats()
    {
        return $this->hasMany(Certificat::class, 'id_user', 'id_user');
    }

    public function specialitesUtilisateur()
    {
        return $this->belongsToMany(Specialite::class, 'utilisateur_specialites', 'id_user', 'id_specialite')
                    ->withPivot('niveau_actuel', 'progression_pourcentage', 'date_inscription');
    }

    public function specialitesFormateur()
    {
        return $this->belongsToMany(Specialite::class, 'formateur_specialites', 'id_formateur', 'id_specialite')
                    ->withPivot('nbr_quiz');
    }

    public function historiqueLacunes()
    {
        return $this->hasMany(HistoriqueLacune::class, 'id_user', 'id_user');
    }

    public function recommandations()
    {
        return $this->hasMany(Recommandation::class, 'id_user', 'id_user');
    }

    // ---- Helpers ----

    public function isAdmin(): bool
    {
        return $this->role === 'ADMIN';
    }

    public function isManager(): bool
    {
        return $this->role === 'MANAGER';
    }

    public function isFormateur(): bool
    {
        return $this->role === 'FORMATEUR';
    }

    public function isUser(): bool
    {
        return $this->role === 'USER';
    }
}