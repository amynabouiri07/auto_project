<?php
// database/seeders/OptionReponseSeeder.php

namespace Database\Seeders;

use App\Models\OptionReponse;
use Illuminate\Database\Seeder;

class OptionReponseSeeder extends Seeder
{
    public function run(): void
    {
        // Question 1 (QCM)
        OptionReponse::insert([
            ['id_question' => 1, 'texte' => 'php artisan make:controller', 'est_correct' => true, 'ordre' => 1],
            ['id_question' => 1, 'texte' => 'php artisan create:controller', 'est_correct' => false, 'ordre' => 2],
            ['id_question' => 1, 'texte' => 'php artisan generate:controller', 'est_correct' => false, 'ordre' => 3],
            ['id_question' => 1, 'texte' => 'php artisan new:controller', 'est_correct' => false, 'ordre' => 4],
        ]);

        // Question 2 (Vrai/Faux)
        OptionReponse::insert([
            ['id_question' => 2, 'texte' => 'Vrai', 'est_correct' => true, 'ordre' => 1],
            ['id_question' => 2, 'texte' => 'Faux', 'est_correct' => false, 'ordre' => 2],
        ]);

        // Question 3 (QCM)
        OptionReponse::insert([
            ['id_question' => 3, 'texte' => 'const', 'est_correct' => true, 'ordre' => 1],
            ['id_question' => 3, 'texte' => 'let', 'est_correct' => false, 'ordre' => 2],
            ['id_question' => 3, 'texte' => 'var', 'est_correct' => false, 'ordre' => 3],
            ['id_question' => 3, 'texte' => 'define', 'est_correct' => false, 'ordre' => 4],
        ]);

        // Question 4 (QCM)
        OptionReponse::insert([
            ['id_question' => 4, 'texte' => 'Pandas', 'est_correct' => true, 'ordre' => 1],
            ['id_question' => 4, 'texte' => 'NumPy', 'est_correct' => false, 'ordre' => 2],
            ['id_question' => 4, 'texte' => 'Matplotlib', 'est_correct' => false, 'ordre' => 3],
        ]);

        // Question 5 (Vrai/Faux)
        OptionReponse::insert([
            ['id_question' => 5, 'texte' => 'Vrai', 'est_correct' => true, 'ordre' => 1],
            ['id_question' => 5, 'texte' => 'Faux', 'est_correct' => false, 'ordre' => 2],
        ]);
    }
}