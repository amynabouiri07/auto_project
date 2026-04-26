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
            Schema::create('certificats', function (Blueprint $table) {
        $table->increments('id_certificat');

        $table->unsignedInteger('id_user');
        $table->foreign('id_user')
            ->references('id_user')->on('users')
            ->cascadeOnDelete();

        $table->unsignedInteger('id_specialite');
        $table->foreign('id_specialite')
            ->references('id_specialite')->on('specialites')
            ->cascadeOnDelete();

        $table->integer('niveau');

        $table->string('reference', 50)->unique();

        $table->decimal('score_moyen', 5, 2);

        $table->dateTime('date_obtention')->useCurrent();

        $table->enum('statut', ['EN_ATTENTE', 'VALIDE', 'REFUSE'])
            ->default('EN_ATTENTE');
    });

        DB::statement('ALTER TABLE certificats ADD CONSTRAINT chk_certificats_score_moyen CHECK (score_moyen BETWEEN 0 AND 100)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificats');
    }
};
