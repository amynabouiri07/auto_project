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
       Schema::create('formations', function (Blueprint $table) {
    $table->increments('id_formation');
    $table->string('titre', 150);
    $table->text('description')->nullable();

    $table->unsignedInteger('id_specialite');
    $table->foreign('id_specialite')
          ->references('id_specialite')->on('specialites')
          ->cascadeOnDelete();

    $table->timestamp('date_creation')->useCurrent();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formations');
    }
};
