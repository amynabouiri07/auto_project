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
       Schema::create('historique_lacune', function (Blueprint $table) {
            $table->increments('id_lacune');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_competence');
            $table->float('taux_reussite');
            $table->unsignedInteger('id_tentative');
            $table->dateTime('date_detection')->useCurrent();

            $table->foreign('id_user')->references('id_user')->on('utilisateur');
            $table->foreign('id_competence')->references('id_competence')->on('competence');
            $table->foreign('id_tentative')->references('id_tentative')->on('tentative');
            $table->index(['id_user', 'id_competence'], 'idx_user_competence');
        });

       
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historique_lacune');
    }
};
