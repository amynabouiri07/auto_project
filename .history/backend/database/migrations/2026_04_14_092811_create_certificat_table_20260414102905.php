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
     Schema::create('certificat', function (Blueprint $table) {
            $table->increments('id_certificat');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_specialite');
            $table->integer('niveau');
            $table->string('reference', 50);
            $table->float('score_moyen');
            $table->dateTime('date_obtention')->useCurrent();
            $table->enum('statut', ['EN_ATTENTE', 'VALIDE', 'REFUSE'])->default('EN_ATTENTE');

            $table->foreign('id_user')->references('id_user')->on('utilisateur');
            $table->foreign('id_specialite')->references('id_specialite')->on('specialite');
            $table->unique('reference', 'uk_certificat_reference');
            $table->index('id_user', 'idx_user');
            $table->index('id_specialite', 'idx_specialite');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificat');
    }
};
