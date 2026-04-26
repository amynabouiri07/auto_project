<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizValidation extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_validation';
    protected $fillable = [
        'id_quiz',
        'id_manager',
        'statut',
        'commentaire',
        'date_validation',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'id_quiz', 'id_quiz');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'id_manager', 'id_user');
    }
}
