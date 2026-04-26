<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attempt extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_attempt';
    protected $fillable = [
        'id_user',
        'id_quiz',
        'date_debut',
        'date_fin',
        'score_total',
        'statut',
        'temps_total',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'id_quiz', 'id_quiz');
    }

    public function answers()
    {
        return $this->hasMany(AttemptAnswer::class, 'id_attempt', 'id_attempt');
    }
}
