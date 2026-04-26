<?php
// database/seeders/FormateurSpecialiteSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FormateurSpecialiteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('formateur_specialites')->insert([
            ['id_formateur' => 3, 'id_specialite' => 1, 'nbr_quiz' => 2],
            ['id_formateur' => 3, 'id_specialite' => 2, 'nbr_quiz' => 1],
        ]);
    }
}