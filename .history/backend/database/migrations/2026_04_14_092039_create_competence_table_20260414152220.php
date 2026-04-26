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
        Schema::create('competence', function (Blueprint $table) {
            $table->increments('id_competence');
            $table->unsignedInteger('id_specialite');
            $table->string('nom', 100);
            $table->text('description')->nullable();
            $table->foreign('id_specialite')->references('id_specialite')->on('specialite')->cascadeOnDelete();
            $table->index('id_specialite', 'idx_specialite');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competence');
    }
};
