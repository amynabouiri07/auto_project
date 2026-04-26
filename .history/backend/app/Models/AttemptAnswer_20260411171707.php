<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttemptAnswer extends Model
{
    use HasFactory;

    protected $primaryKey = ['id_attempt', 'id_question'];
    public $incrementing = false;

    protected $fillable = [
        'id_attempt',
        'id_question',
        'id_answer',
        'reponse_texte',
        'score_obtenu',
        'temps_reponse',
    ];

    public function attempt()
    {
        return $this->belongsTo(Attempt::class, 'id_attempt', 'id_attempt');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'id_question', 'id_question');
    }

    public function answer()
    {
        return $this->belongsTo(Answer::class, 'id_answer', 'id_answer');
    }
}
