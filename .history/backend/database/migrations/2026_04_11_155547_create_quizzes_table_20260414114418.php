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
        Schema::create('quiz', function (Blueprint $table) {
            $table->increments('id_quiz');
            $table->string('titre', 150);
            $table->text('description')->nullable();
            $table->integer('difficulte');
            $table->integer('duree_minutes');
            $table->integer('nb_questions_min')->default(8);
            $table->enum('statut', ['DRAFT', 'EN_ATTENTE', 'VALIDE', 'REFUSE'])->default('DRAFT');
            $table->boolean('est_quiz_ia')->default(false);
            $table->unsignedInteger('id_formation')->nullable();
            $table->unsignedInteger('id_specialite');
            $table->unsignedInteger('created_by')->comment('FK vers utilisateur (role = FORMATEUR)');
            $table->unsignedInteger('validated_by')->nullable()->comment('FK vers utilisateur (role = MANAGER)');
            $table->dateTime('date_creation')->useCurrent();

            $table->foreign('id_formation')->references('id_formation')->on('formation')->nullOnDelete();
            $table->foreign('id_specialite')->references('id_specialite')->on('specialite');
            $table->foreign('created_by')->references('id_user')->on('utilisateur');
            $table->foreign('validated_by')->references('id_user')->on('utilisateur');
        });

        DB::statement('ALTER TABLE quiz ADD CONSTRAINT chk_quiz_difficulte CHECK (difficulte BETWEEN 1 AND 5)');
        DB::statement('ALTER TABLE quiz ADD CONSTRAINT chk_quiz_duree_minutes CHECK (duree_minutes > 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz');
    }
};
