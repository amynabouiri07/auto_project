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
       Schema::create('niveau_critere', function (Blueprint $table) {
            $table->increments('id_critere');
            $table->unsignedInteger('id_specialite');
            $table->integer('niveau');
            $table->float('score_min_requis');
            $table->integer('nb_quiz_requis')->default(1);
            $table->text('description')->nullable();

            $table->foreign('id_specialite')->references('id_specialite')->on('specialite')->cascadeOnDelete();
            $table->unique(['id_specialite', 'niveau'], 'uk_niveau');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('niveau_critere');
    }
};
