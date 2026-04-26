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
        Schema::create('specialite', function (Blueprint $table) {
            $table->increments('id_specialite');
            $table->string('nom',100);
            $table->text('description')->nullable();
            $table->integer('niveaux_max')->default(6);
            $table->dateTime('created_at')->useCurrent();
        });

        DB::statement('ALTER TABLE specialite ADD CONSTRAINT chk_specialite_niveaux_max CHECK (niveaux_max > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('specialite');
    }
};
