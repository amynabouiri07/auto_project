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
            $table->unsignedInteger('id_tentative');
            $table->unsignedInteger('id_question');
            $table->unsignedInteger('id_option_choisie');
            $table->boolean('est_correct')->default(false);
            $table->dateTime('date_reponse')->useCurrent();

            $table->foreign('id_tentative')->references('id_tentative')->on('tentative')->cascadeOnDelete();
            $table->foreign('id_question')->references('id_question')->on('question');
            $table->foreign('id_option_choisie')->references('id_option')->on('option_reponse');
            $table->index('id_tentative', 'idx_tentative');
            $table->index('id_question', 'idx_question');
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
