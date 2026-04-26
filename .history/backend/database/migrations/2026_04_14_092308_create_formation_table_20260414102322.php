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
        Schema::create('formation', function (Blueprint $table) {
            $table->increments('id_formation');
            $table->string('titre', 150);
            $table->text('description')->nullable();
            $table->unsignedInteger('id_specialite');
            $table->dateTime('date_creation')->useCurrent();

            $table->foreign('id_specialite')->references('id_specialite')->on('specialite')->cascadeOnDelete();
            $table->index('id_specialite', 'idx_specialite');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formation');
    }
};
