<?php
// app/Models/Competence.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competence extends Model
{
    use HasFactory;

    protected $table = 'competences';
    protected $primaryKey = 'id_competence';

    protected $fillable = [
        'id_specialite',
        'nom',
        'description',
    ];

    public function specialite()
    {
        return $this->belongsTo(Specialite::class, 'id_specialite', 'id_specialite');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'id_competence', 'id_competence');
    }

    public function historiqueLacunes()
    {
        return $this->hasMany(HistoriqueLacune::class, 'id_competence', 'id_competence');
    }

    public function recommandations()
    {
        return $this->hasMany(Recommandation::class, 'id_competence', 'id_competence');
    }
}