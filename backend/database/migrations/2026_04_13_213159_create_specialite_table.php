<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('specialites', function (Blueprint $table) {
            $table->increments('id_specialite');
            $table->string('nom',100);
            $table->text('description')->nullable();
            $table->unsignedInteger('niveaux_max')->default(6);
            $table->timestamps();
      });

        DB::statement('ALTER TABLE specialites ADD CONSTRAINT chk_specialites_niveaux_max CHECK (niveaux_max > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('specialites');
    }
};
