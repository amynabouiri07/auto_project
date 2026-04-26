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
    Schema::create('reponse_utilisateurs', function (Blueprint $table) {
    $table->increments('id_reponse');

    $table->unsignedInteger('id_tentative');
    $table->foreign('id_tentative')
          ->references('id_tentative')->on('tentatives')
          ->cascadeOnDelete();

    $table->unsignedInteger('id_question');
    $table->foreign('id_question')
          ->references('id_question')->on('questions')
          ->cascadeOnDelete();

    $table->unsignedInteger('id_option_choisie');
    $table->foreign('id_option_choisie')
          ->references('id_option')->on('option_reponses');

    $table->dateTime('date_reponse')->useCurrent();

    $table->unique(['id_tentative', 'id_question'], 'uk_reponse_unique');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reponse_utilisateurs');
    }
};
