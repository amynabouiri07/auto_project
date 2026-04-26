<?php
// app/Models/HistoriqueLacune.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueLacune extends Model
{
    use HasFactory;

    protected $table = 'historique_lacunes';
    protected $primaryKey = 'id_lacune';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_competence',
        'id_tentative',
        'taux_reussite',
        'date_detection',
    ];

    protected $casts = [
        'taux_reussite'  => 'decimal:2',
        'date_detection' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function competence()
    {
        return $this->belongsTo(Competence::class, 'id_competence', 'id_competence');
    }

    public function tentative()
    {
        return $this->belongsTo(Tentative::class, 'id_tentative', 'id_tentative');
    }
}