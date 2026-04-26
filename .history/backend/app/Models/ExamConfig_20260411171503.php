<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamConfig extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_config';
    protected $fillable = [
        'id_quiz',
        'nombre_questions',
        'temps_limite',
        'mode',
        'score_minimum',
        'created_by',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class, 'id_quiz', 'id_quiz');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }
}
