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
         Schema::create('utilisateur_specialite', function (Blueprint $table) {
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_specialite');
            $table->integer('niveau_actuel')->default(1);
            $table->float('progression_pourcentage')->default(0.0);
            $table->dateTime('date_inscription')->useCurrent();

            $table->primary(['id_user', 'id_specialite']);
            $table->foreign('id_user')->references('id_user')->on('utilisateur')->cascadeOnDelete();
            $table->foreign('id_specialite')->references('id_specialite')->on('specialite')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilisateur_specialite');
    }
};
