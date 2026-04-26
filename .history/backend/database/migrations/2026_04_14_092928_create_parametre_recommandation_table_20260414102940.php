<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
         Schema::create('parametre_recommandation', function (Blueprint $table) {
            $table->increments('id_parametre');
            $table->float('seuil_reussite_quiz')->default(60.0);
            $table->float('seuil_lacune_competence')->default(60.0);
            $table->integer('pct_question_lacune')->default(60);
            $table->integer('pct_question_validation')->default(70);
            $table->integer('nb_min_question_ia')->default(10);
            $table->integer('nb_max_question_ia')->default(20);
            $table->boolean('retour_niveau_inferieur')->default(false);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parametre_recommandation');
    }
};
