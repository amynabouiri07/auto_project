<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HistoriqueLacune;

class HistoriqueLacuneSeeder extends Seeder
{
    public function run(): void
    {
        HistoriqueLacune::insert([
            ['id_user'=>4,'id_competence'=>3,'id_tentative'=>2,'taux_reussite'=>50.00,'date_detection'=>now()],
        ]);
    }
}