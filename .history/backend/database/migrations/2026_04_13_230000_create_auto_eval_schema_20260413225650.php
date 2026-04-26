<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateur', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email', 150);
            $table->string('mot_de_passe', 255);
            $table->enum('role', ['ADMIN', 'MANAGER', 'FORMATEUR', 'USER'])->default('USER');
            $table->enum('statut', ['ACTIF', 'BLOQUE', 'SUPPRIME'])->default('ACTIF');
            $table->dateTime('created_at')->useCurrent();
            $table->dateTime('updated_at')->nullable();

            $table->unique('email', 'uk_utilisateur_email');
            $table->index('role', 'idx_role');
            $table->index('statut', 'idx_statut');
            $table->index('email', 'idx_email');
        });

        Schema::create('specialite', function (Blueprint $table) {
            $table->increments('id_specialite');
            $table->string('nom', 100);
            $table->text('description')->nullable();
            $table->integer('niveaux_max')->default(5);
            $table->dateTime('created_at')->useCurrent();
        });

        Schema::create('competence', function (Blueprint $table) {
            $table->increments('id_competence');
            $table->unsignedInteger('id_specialite');
            $table->string('nom', 100);
            $table->text('description')->nullable();
            $table->foreign('id_specialite')->references('id_specialite')->on('specialite')->cascadeOnDelete();
            $table->index('id_specialite', 'idx_specialite');
        });

        Schema::create('utilisateur_specialite', function (Blueprint $table) {
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_specialite');
            $table->integer('niveau_actuel')->default(1);
            $table->float('progression_pourcentage')->default(0.0);
            $table->dateTime('date_inscription')->useCurrent();

            $table->primary(['id_user', 'id_specialite']);
            $table->foreign('id_user')->references('id_user')->on('utilisateur')->cascadeOnDelete();
            $table->foreign('id_specialite')->references('id_specialite')->on('specialite')->cascadeOnDelete();
        });

        Schema::create('formateur_specialite', function (Blueprint $table) {
            $table->unsignedInteger('id_formateur');
            $table->unsignedInteger('id_specialite');
            $table->integer('nbr_quiz')->default(0);

            $table->primary(['id_formateur', 'id_specialite']);
            $table->foreign('id_formateur')->references('id_user')->on('utilisateur')->cascadeOnDelete();
            $table->foreign('id_specialite')->references('id_specialite')->on('specialite')->cascadeOnDelete();
        });

        Schema::create('formation', function (Blueprint $table) {
            $table->increments('id_formation');
            $table->string('titre', 150);
            $table->text('description')->nullable();
            $table->unsignedInteger('id_specialite');
            $table->dateTime('date_creation')->useCurrent();

            $table->foreign('id_specialite')->references('id_specialite')->on('specialite')->cascadeOnDelete();
            $table->index('id_specialite', 'idx_specialite');
        });

        Schema::create('quiz', function (Blueprint $table) {
            $table->increments('id_quiz');
            $table->string('titre', 150);
            $table->text('description')->nullable();
            $table->integer('difficulte');
            $table->integer('duree_minutes');
            $table->integer('nb_questions_min')->default(5);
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
            $table->index('statut', 'idx_statut');
            $table->index('id_specialite', 'idx_specialite');
            $table->index('created_by', 'idx_created_by');
        });

        Schema::create('question', function (Blueprint $table) {
            $table->increments('id_question');
            $table->unsignedInteger('id_quiz');
            $table->unsignedInteger('id_competence');
            $table->text('enonce');
            $table->enum('type', ['QCM', 'VRAI_FAUX'])->default('QCM');
            $table->float('difficulte')->nullable();
            $table->float('poids_pourcentage');
            $table->integer('ordre')->default(1);

            $table->foreign('id_quiz')->references('id_quiz')->on('quiz')->cascadeOnDelete();
            $table->foreign('id_competence')->references('id_competence')->on('competence');
            $table->index('id_quiz', 'idx_quiz');
            $table->index('id_competence', 'idx_competence');
        });

        Schema::create('option_reponse', function (Blueprint $table) {
            $table->increments('id_option');
            $table->unsignedInteger('id_question');
            $table->text('texte');
            $table->boolean('est_correct')->default(false);
            $table->integer('ordre')->default(1);

            $table->foreign('id_question')->references('id_question')->on('question')->cascadeOnDelete();
            $table->index('id_question', 'idx_question');
        });

        Schema::create('tentative', function (Blueprint $table) {
            $table->increments('id_tentative');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_quiz');
            $table->dateTime('date_debut')->useCurrent();
            $table->dateTime('date_fin')->nullable();
            $table->float('score_total')->nullable();
            $table->integer('temps_total_secondes')->nullable();
            $table->enum('statut', ['EN_COURS', 'TERMINE', 'ECHOUE', 'REUSSI'])->default('EN_COURS');
            $table->integer('numero_tentative')->default(1);

            $table->foreign('id_user')->references('id_user')->on('utilisateur');
            $table->foreign('id_quiz')->references('id_quiz')->on('quiz');
            $table->index('id_user', 'idx_user');
            $table->index('id_quiz', 'idx_quiz');
            $table->index('statut', 'idx_statut');
        });

        Schema::create('reponse_utilisateur', function (Blueprint $table) {
            $table->increments('id_reponse');
            $table->unsignedInteger('id_tentative');
            $table->unsignedInteger('id_question');
            $table->unsignedInteger('id_option_choisie');
            $table->boolean('est_correct')->default(false);
            $table->dateTime('date_reponse')->useCurrent();

            $table->foreign('id_tentative')->references('id_tentative')->on('tentative')->cascadeOnDelete();
            $table->foreign('id_question')->references('id_question')->on('question');
            $table->foreign('id_option_choisie')->references('id_option')->on('option_reponse');
            $table->index('id_tentative', 'idx_tentative');
            $table->index('id_question', 'idx_question');
            $table->unique(['id_tentative', 'id_question'], 'uk_reponse_unique');
        });

        Schema::create('validation_quiz', function (Blueprint $table) {
            $table->increments('id_validation');
            $table->unsignedInteger('id_quiz');
            $table->unsignedInteger('id_manager')->comment('FK vers utilisateur (role = MANAGER)');
            $table->text('commentaire')->nullable();
            $table->enum('decision', ['VALIDE', 'REFUSE']);
            $table->dateTime('date_validation')->useCurrent();

            $table->foreign('id_quiz')->references('id_quiz')->on('quiz');
            $table->foreign('id_manager')->references('id_user')->on('utilisateur');
            $table->index('id_quiz', 'idx_quiz');
        });

        Schema::create('certificat', function (Blueprint $table) {
            $table->increments('id_certificat');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_specialite');
            $table->integer('niveau');
            $table->string('reference', 50);
            $table->float('score_moyen');
            $table->dateTime('date_obtention')->useCurrent();
            $table->enum('statut', ['EN_ATTENTE', 'VALIDE', 'REFUSE'])->default('EN_ATTENTE');

            $table->foreign('id_user')->references('id_user')->on('utilisateur');
            $table->foreign('id_specialite')->references('id_specialite')->on('specialite');
            $table->unique('reference', 'uk_certificat_reference');
            $table->index('id_user', 'idx_user');
            $table->index('id_specialite', 'idx_specialite');
        });

        Schema::create('parametre_recommandation', function (Blueprint $table) {
            $table->increments('id_parametre');
            $table->float('seuil_reussite_quiz')->default(60.0);
            $table->float('seuil_lacune_competence')->default(60.0);
            $table->integer('pct_question_lacune')->default(60);
            $table->integer('pct_question_validation')->default(70);
            $table->integer('nb_min_question_ia')->default(10);
            $table->integer('nb_max_question_ia')->default(20);
            $table->boolean('retour_niveau_inferieur')->default(false);
        });

        Schema::create('niveau_critere', function (Blueprint $table) {
            $table->increments('id_critere');
            $table->unsignedInteger('id_specialite');
            $table->integer('niveau');
            $table->float('score_min_requis');
            $table->integer('nb_quiz_requis')->default(1);
            $table->text('description')->nullable();

            $table->foreign('id_specialite')->references('id_specialite')->on('specialite')->cascadeOnDelete();
            $table->unique(['id_specialite', 'niveau'], 'uk_niveau');
        });

        Schema::create('historique_lacune', function (Blueprint $table) {
            $table->increments('id_lacune');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_competence');
            $table->float('taux_reussite');
            $table->unsignedInteger('id_tentative');
            $table->dateTime('date_detection')->useCurrent();

            $table->foreign('id_user')->references('id_user')->on('utilisateur');
            $table->foreign('id_competence')->references('id_competence')->on('competence');
            $table->foreign('id_tentative')->references('id_tentative')->on('tentative');
            $table->index(['id_user', 'id_competence'], 'idx_user_competence');
        });

        Schema::create('recommandation', function (Blueprint $table) {
            $table->increments('id_recommandation');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_competence');
            $table->float('taux_reussite');
            $table->text('suggestion');
            $table->unsignedInteger('id_quiz_ia')->nullable()->comment('Quiz de remediation genere par IA');
            $table->dateTime('date_creation')->useCurrent();

            $table->foreign('id_user')->references('id_user')->on('utilisateur');
            $table->foreign('id_competence')->references('id_competence')->on('competence');
            $table->foreign('id_quiz_ia')->references('id_quiz')->on('quiz')->nullOnDelete();
            $table->index('id_user', 'idx_user');
            $table->index('id_competence', 'idx_competence');
        });

        DB::statement('ALTER TABLE utilisateur MODIFY updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP');

        $this->addCheckConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        Schema::dropIfExists('recommandation');
        Schema::dropIfExists('historique_lacune');
        Schema::dropIfExists('niveau_critere');
        Schema::dropIfExists('parametre_recommandation');
        Schema::dropIfExists('certificat');
        Schema::dropIfExists('validation_quiz');
        Schema::dropIfExists('reponse_utilisateur');
        Schema::dropIfExists('tentative');
        Schema::dropIfExists('option_reponse');
        Schema::dropIfExists('question');
        Schema::dropIfExists('quiz');
        Schema::dropIfExists('formation');
        Schema::dropIfExists('formateur_specialite');
        Schema::dropIfExists('utilisateur_specialite');
        Schema::dropIfExists('competence');
        Schema::dropIfExists('specialite');
        Schema::dropIfExists('utilisateur');

        Schema::enableForeignKeyConstraints();
    }

    private function addCheckConstraints(): void
    {
        $statements = [
            'ALTER TABLE specialite ADD CONSTRAINT chk_specialite_niveaux_max CHECK (niveaux_max > 0)',
            'ALTER TABLE utilisateur_specialite ADD CONSTRAINT chk_utilisateur_specialite_niveau_actuel CHECK (niveau_actuel >= 1)',
            'ALTER TABLE utilisateur_specialite ADD CONSTRAINT chk_utilisateur_specialite_progression CHECK (progression_pourcentage BETWEEN 0 AND 100)',
            'ALTER TABLE quiz ADD CONSTRAINT chk_quiz_difficulte CHECK (difficulte BETWEEN 1 AND 5)',
            'ALTER TABLE quiz ADD CONSTRAINT chk_quiz_duree_minutes CHECK (duree_minutes > 0)',
            'ALTER TABLE question ADD CONSTRAINT chk_question_difficulte CHECK (difficulte BETWEEN 0 AND 5)',
            'ALTER TABLE question ADD CONSTRAINT chk_question_poids CHECK (poids_pourcentage BETWEEN 0 AND 100)',
            'ALTER TABLE tentative ADD CONSTRAINT chk_tentative_score_total CHECK (score_total BETWEEN 0 AND 100)',
            'ALTER TABLE certificat ADD CONSTRAINT chk_certificat_score_moyen CHECK (score_moyen BETWEEN 0 AND 100)',
            'ALTER TABLE parametre_recommandation ADD CONSTRAINT chk_parametre_recommandation_seuil_quiz CHECK (seuil_reussite_quiz BETWEEN 0 AND 100)',
            'ALTER TABLE parametre_recommandation ADD CONSTRAINT chk_parametre_recommandation_seuil_lacune CHECK (seuil_lacune_competence BETWEEN 0 AND 100)',
            'ALTER TABLE niveau_critere ADD CONSTRAINT chk_niveau_critere_score CHECK (score_min_requis BETWEEN 0 AND 100)',
            'ALTER TABLE historique_lacune ADD CONSTRAINT chk_historique_lacune_taux CHECK (taux_reussite BETWEEN 0 AND 100)',
            'ALTER TABLE recommandation ADD CONSTRAINT chk_recommandation_taux CHECK (taux_reussite BETWEEN 0 AND 100)',
        ];

        foreach ($statements as $statement) {
            DB::statement($statement);
        }
    }
};
