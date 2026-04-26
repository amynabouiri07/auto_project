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
        Schema::create('parametres_recommandation', function (Blueprint $table) {
    $table->increments('id_parametre');

    $table->decimal('seuil_reussite_quiz', 5, 2)->default(60.00);
    $table->decimal('seuil_lacune_competence', 5, 2)->default(60.00);

    $table->integer('pct_question_lacune')->default(60);
    $table->integer('pct_question_validation')->default(70);

    $table->integer('nb_min_question_ia')->default(10);
    $table->integer('nb_max_question_ia')->default(20);

    $table->boolean('retour_niveau_inferieur')->default(false);

    $table->timestamps();
});

        DB::statement('ALTER TABLE parametres_recommandation ADD CONSTRAINT chk_param_recos_seuil_quiz CHECK (seuil_reussite_quiz BETWEEN 0 AND 100)');
        DB::statement('ALTER TABLE parametres_recommandation ADD CONSTRAINT chk_param_recos_seuil_lacune CHECK (seuil_lacune_competence BETWEEN 0 AND 100)');
        DB::statement('ALTER TABLE parametres_recommandation  ADD CONSTRAINT chk_param_recos_pct_lacune CHECK (pct_question_lacune BETWEEN 0 AND 100)');
        DB::statement('ALTER TABLE parametres_recommandation  ADD CONSTRAINT chk_param_recos_pct_validation CHECK (pct_question_validation BETWEEN 0 AND 100)');
        DB::statement('ALTER TABLE parametres_recommandation  ADD CONSTRAINT chk_param_recos_nb_min CHECK (nb_min_question_ia >= 1)');
        DB::statement('ALTER TABLE parametre_recommandations ADD CONSTRAINT chk_param_recos_nb_max CHECK (nb_max_question_ia >= nb_min_question_ia)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parametre_recommandations');
    }
};
