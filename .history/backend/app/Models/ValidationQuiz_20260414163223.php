<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ValidationQuiz extends Model
{
    use HasFactory;

    protected $table = 'quiz_validations';
    protected $primaryKey = 'id_validation';
    public $timestamps = true;

    protected $fillable = [
        'id_quiz',
        'id_manager',
        'commentaire',
        'decision',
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
