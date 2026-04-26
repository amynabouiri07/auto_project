<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormateurSpecialite extends Model
{
    use HasFactory;

    protected $table = 'formateur_specialites';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_formateur',
        'id_specialite',
        'nbr_quiz',
    ];

    public function formateur()
    {
        return $this->belongsTo(User::class, 'id_formateur', 'id_user');
    }

    public function specialite()
    {
        return $this->belongsTo(Specialite::class, 'id_specialite', 'id_specialite');
    }
}
