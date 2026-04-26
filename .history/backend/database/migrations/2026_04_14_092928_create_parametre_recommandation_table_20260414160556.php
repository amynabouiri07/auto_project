<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        

        DB::statement('ALTER TABLE parametre_recommandation ADD CONSTRAINT chk_parametre_recommandation_seuil_quiz CHECK (seuil_reussite_quiz BETWEEN 0 AND 100)');
        DB::statement('ALTER TABLE parametre_recommandation ADD CONSTRAINT chk_parametre_recommandation_seuil_lacune CHECK (seuil_lacune_competence BETWEEN 0 AND 100)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parametre_recommandation');
    }
};
