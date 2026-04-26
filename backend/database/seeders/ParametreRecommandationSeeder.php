<?php
// database/seeders/ParametreRecommandationSeeder.php

namespace Database\Seeders;

use App\Models\ParametreRecommandation;
use Illuminate\Database\Seeder;

class ParametreRecommandationSeeder extends Seeder
{
    public function run(): void
    {
        ParametreRecommandation::create([
            'seuil_reussite_quiz'     => 60.00,
            'seuil_lacune_competence' => 60.00,
            'pct_question_lacune'     => 60,
            'pct_question_validation' => 70,
            'nb_min_question_ia'      => 10,
            'nb_max_question_ia'      => 20,
            'retour_niveau_inferieur' => false,
        ]);
    }
}