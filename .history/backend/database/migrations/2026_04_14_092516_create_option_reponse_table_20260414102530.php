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
      Schema::create('option_reponse', function (Blueprint $table) {
            $table->increments('id_option');
            $table->unsignedInteger('id_question');
            $table->text('texte');
            $table->boolean('est_correct')->default(false);
            $table->integer('ordre')->default(1);

            $table->foreign('id_question')->references('id_question')->on('question')->cascadeOnDelete();
            $table->index('id_question', 'idx_question');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('option_reponse');
    }
};
