<?php
// database/seeders/QuizSeeder.php

namespace Database\Seeders;

use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        Quiz::insert([
            [
                'titre' => 'Quiz Laravel Basics', 'description' => 'Routes, Controllers, Eloquent',
                'difficulte' => 3, 'duree_minutes' => 20, 'nb_questions_min' => 10,
                'statut' => 'VALIDE', 'est_quiz_ia' => false,
                'id_formation' => 1, 'id_specialite' => 1,
                'created_by' => 3, 'validated_by' => 2,
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'titre' => 'Quiz Python ML', 'description' => 'NumPy, Pandas, Scikit-learn',
                'difficulte' => 4, 'duree_minutes' => 30, 'nb_questions_min' => 10,
                'statut' => 'EN_ATTENTE', 'est_quiz_ia' => false,
                'id_formation' => 2, 'id_specialite' => 2,
                'created_by' => 3, 'validated_by' => null,
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}