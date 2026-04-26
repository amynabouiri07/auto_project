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
        Schema::create('specialite', function (Blueprint $table) {
            $table->id('id_specialite');
            $table->string('nom');
            $table->id('id_specialite');
            $table->id('id_specialite');
            $table->id('id_specialite');
            $table->timestamps();
            $table->string('nom', 100);
            $table->text('description')->nullable();
            $table->integer('niveaux_max')->default(5);
            $table->dateTime('created_at')->useCurrent();
            $table->check('niveaux_max > 0');
        });
        }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {}
};
