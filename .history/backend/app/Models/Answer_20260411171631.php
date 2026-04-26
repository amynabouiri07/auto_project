<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_answer';
    protected $fillable = [
        'id_question',
        'texte',
        'is_correct',
    ];

    public function question()
    {
        return $this->belongsTo(Question::class, 'id_question', 'id_question');
    }
}
