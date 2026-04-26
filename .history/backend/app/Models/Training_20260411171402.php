<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_training';
    protected $fillable = [
        'titre',
        'description',
    ];

    public function quizzes()
    {
        return $this->hasMany(Quiz::class, 'id_training', 'id_training');
    }
}
