<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_quiz';
    protected $fillable = [
        'titre',
        'difficulte',
        'temps_limite',
        'statut',
        'id_training',
        'created_by',
        'validated_by',
    ];

    public function training()
    {
        return $this->belongsTo(Training::class, 'id_training', 'id_training');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by', 'id_user');
    }

    public function validations()
    {
        return $this->hasMany(QuizValidation::class, 'id_quiz', 'id_quiz');
    }

    public function examConfigs()
    {
        return $this->hasMany(ExamConfig::class, 'id_quiz', 'id_quiz');
    }

    public function attempts()
    {
        return $this->hasMany(Attempt::class, 'id_quiz', 'id_quiz');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'id_quiz', 'id_quiz');
    }
}
