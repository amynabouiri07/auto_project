<?php
// database/seeders/QuestionSeeder.php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        // Quiz 1 – Laravel
        Question::insert([
            ['id_quiz' => 1, 'id_competence' => 3, 'enonce' => 'Quelle commande crée un controller Laravel ?', 'type' => 'QCM', 'difficulte' => 2, 'poids_pourcentage' => 10.00, 'ordre' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_quiz' => 1, 'id_competence' => 3, 'enonce' => 'Eloquent est un ORM.', 'type' => 'VRAI_FAUX', 'difficulte' => 1, 'poids_pourcentage' => 10.00, 'ordre' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['id_quiz' => 1, 'id_competence' => 2, 'enonce' => 'Quel mot-clé JS déclare une constante ?', 'type' => 'QCM', 'difficulte' => 1, 'poids_pourcentage' => 10.00, 'ordre' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Quiz 2 – Python ML
        Question::insert([
            ['id_quiz' => 2, 'id_competence' => 4, 'enonce' => 'Quelle bibliothèque est utilisée pour les DataFrames ?', 'type' => 'QCM', 'difficulte' => 2, 'poids_pourcentage' => 15.00, 'ordre' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['id_quiz' => 2, 'id_competence' => 5, 'enonce' => 'KNN est un algorithme supervisé.', 'type' => 'VRAI_FAUX', 'difficulte' => 3, 'poids_pourcentage' => 15.00, 'ordre' => 2, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}