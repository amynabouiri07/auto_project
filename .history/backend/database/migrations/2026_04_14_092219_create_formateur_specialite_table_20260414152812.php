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
        Schema::create('formateur_specialite', function (Blueprint $table) {
            $table->unsignedInteger('id_formateur')->comment('FK vers users (role = FORMATEUR)');;
            $table->unsignedInteger('id_specialite');
            $table->integer('nbr_quiz')->default(0);

            $table->primary(['id_formateur', 'id_specialite']);
            $table->foreign('id_formateur')->references('id_user')->on('utilisateur')->cascadeOnDelete();
            $table->foreign('id_specialite')->references('id_specialite')->on('specialite')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formateur_specialite');
    }
};
