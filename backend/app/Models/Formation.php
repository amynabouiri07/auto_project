<?php
// app/Models/Formation.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Formation extends Model
{
    use HasFactory;

    protected $table = 'formations';
    protected $primaryKey = 'id_formation';
    public $timestamps = false;

    protected $fillable = [
        'titre',
        'description',
        'id_specialite',
    ];

    protected $casts = [
        'date_creation' => 'datetime',
    ];

    public function specialite()
    {
        return $this->belongsTo(Specialite::class, 'id_specialite', 'id_specialite');
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'id_formation', 'id_formation');
    }
}