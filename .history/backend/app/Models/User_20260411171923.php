<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $primaryKey = 'id_user';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'password',
        'role',
        'niveau_global',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'niveau_global' => 'float',
        ];
    }

    public function quizzesCreated()
    {
        return $this->hasMany(Quiz::class, 'created_by', 'id_user');
    }

    public function quizzesValidated()
    {
        return $this->hasMany(Quiz::class, 'validated_by', 'id_user');
    }

    public function quizValidations()
    {
        return $this->hasMany(QuizValidation::class, 'id_manager', 'id_user');
    }

    public function examConfigs()
    {
        return $this->hasMany(ExamConfig::class, 'created_by', 'id_user');
    }

    public function attempts()
    {
        return $this->hasMany(Attempt::class, 'id_user', 'id_user');
    }
}
