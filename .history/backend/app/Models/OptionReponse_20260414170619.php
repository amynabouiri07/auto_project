<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OptionReponse extends Model
{
    use HasFactory;

    protected $table = 'options_reponses';
    protected $primaryKey = 'id_option';
    public $timestamps = false;

    protected $fillable = [
        'id_question',
        'texte',
        'est_correct',
        'ordre',
    ];

    protected function casts(): array
    {
        return [
            'est_correct' => 'boolean',
        ];
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'id_question', 'id_question');
    }

    public function reponsesUtilisateur()
    {
        return $this->hasMany(ReponseUtilisateur::class, 'id_option_choisie', 'id_option');
    }
}
