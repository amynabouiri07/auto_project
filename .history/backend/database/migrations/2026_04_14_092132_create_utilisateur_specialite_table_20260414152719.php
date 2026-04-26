<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateur_specialite', function (Blueprint $table) {
            $table->unsignedInteger('id_user'); $table->unsignedInteger('id_manager')->comment('FK vers users (role = MANAGER)');
            $table->unsignedInteger('id_specialite');
            $table->integer('niveau_actuel')->default(1);
            $table->decimal('progression_pourcentage', 5, 2)->default(0);
            $table->dateTime('date_inscription')->useCurrent();

            $table->primary(['id_user', 'id_specialite']);

            $table->foreign('id_user')
                  ->references('id_user')->on('users')
                  ->cascadeOnDelete();

            $table->foreign('id_specialite')
                  ->references('id_specialite')->on('specialite')
                  ->cascadeOnDelete();
        });

        DB::statement('ALTER TABLE utilisateur_specialite ADD CONSTRAINT chk_utilisateur_specialite_niveau_actuel CHECK (niveau_actuel >= 1)');
        DB::statement('ALTER TABLE utilisateur_specialite ADD CONSTRAINT chk_utilisateur_specialite_progression CHECK (progression_pourcentage BETWEEN 0 AND 100)');
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateur_specialite');
    }
};
