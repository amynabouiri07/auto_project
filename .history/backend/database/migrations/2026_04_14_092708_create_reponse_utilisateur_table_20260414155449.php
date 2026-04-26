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
    Schema::create('reponse_utilisateur', function (Blueprint $table) {
    $table->increments('id_reponse');

    $table->foreignId('id_tentative')
          ->constrained('tentative', 'id_tentative')
          ->cascadeOnDelete();

    $table->foreignId('id_question')
          ->constrained('question', 'id_question')
          ->cascadeOnDelete();

    $table->foreignId('id_option_choisie')
          ->constrained('option_reponse', 'id_option');

    $table->dateTime('date_reponse')->useCurrent();

    $table->unique(['id_tentative', 'id_question'], 'uk_reponse_unique');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reponse_utilisateur');
    }
};
