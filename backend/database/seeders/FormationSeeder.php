<?php
// database/seeders/FormationSeeder.php

namespace Database\Seeders;

use App\Models\Formation;
use Illuminate\Database\Seeder;

class FormationSeeder extends Seeder
{
    public function run(): void
    {
        Formation::insert([
            ['titre' => 'Formation Laravel Avancé', 'description' => 'API REST, Queues, Tests', 'id_specialite' => 1],
            ['titre' => 'Introduction au Machine Learning', 'description' => 'Régression, classification', 'id_specialite' => 2],
            ['titre' => 'Sécurité des réseaux', 'description' => 'Firewalls, VPN, détection d\'intrusion', 'id_specialite' => 3],
        ]);
    }
}