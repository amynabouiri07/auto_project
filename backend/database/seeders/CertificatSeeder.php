<?php
// database/seeders/CertificatSeeder.php

namespace Database\Seeders;

use App\Models\Certificat;
use Illuminate\Database\Seeder;

class CertificatSeeder extends Seeder
{
    public function run(): void
    {
        Certificat::create([
            'id_user'       => 4,
            'id_specialite' => 1,
            'niveau'        => 2,
            'reference'     => 'CERT-DEVWEB01',
            'score_moyen'   => 80.00,
            'statut'        => 'VALIDE',
        ]);
    }
}