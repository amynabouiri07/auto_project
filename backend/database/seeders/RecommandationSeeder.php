<?php
// database/seeders/RecommandationSeeder.php

namespace Database\Seeders;

use App\Models\Recommandation;
use Illuminate\Database\Seeder;

class RecommandationSeeder extends Seeder
{
    public function run(): void
    {
        Recommandation::create([
            'id_user'       => 5,
            'id_competence' => 3,
            'taux_reussite' => 30.00,
            'suggestion'    => 'Revoir les bases de Laravel : routing et controllers.',
            'id_quiz_ia'    => null,
        ]);
    }
}