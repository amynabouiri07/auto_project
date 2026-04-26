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

    $table->foreignId('id_specialite')
          ->constrained('specialite', 'id_specialite')
          ->cascadeOnDelete();

    $table->timestamp('date_creation')->useCurrent();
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
