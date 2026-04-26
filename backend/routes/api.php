<?php
// routes/api.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\SpecialiteController;
use App\Http\Controllers\CompetenceController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizValidationController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\TentativeController;
use App\Http\Controllers\CertificatController;
use App\Http\Controllers\RecommandationController;
use App\Http\Controllers\ParametreRecommandationController;
use App\Http\Controllers\NiveauCritereController;

// ========================================
// ROUTES PUBLIQUES (pas de token requis)
// ========================================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ========================================
// ROUTES PROTÉGÉES (token Sanctum requis)
// ========================================
Route::middleware('auth:sanctum')->group(function () {

    // ---- Auth ----
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::put('/change-password', [AuthController::class, 'changePassword']);

    // ================================================
    // ADMIN UNIQUEMENT
    // ================================================
    Route::middleware('role:ADMIN')->group(function () {
        Route::apiResource('users', UtilisateurController::class);
        Route::get('/parametres-recommandation', [ParametreRecommandationController::class, 'show']);
        Route::put('/parametres-recommandation', [ParametreRecommandationController::class, 'update']);
    });

    // ================================================
    // ADMIN + MANAGER
    // ================================================
    Route::middleware('role:ADMIN,MANAGER')->group(function () {
        // Gestion spécialités
        Route::apiResource('specialites', SpecialiteController::class);
        // Gestion compétences
        Route::apiResource('competences', CompetenceController::class);
        // Gestion formations
        Route::apiResource('formations', FormationController::class);
        // Niveau critères
        Route::apiResource('niveau-criteres', NiveauCritereController::class)->only(['index', 'store', 'update']);
        // Certificats (gestion)
        Route::apiResource('certificats', CertificatController::class)->only(['index', 'show']);
        Route::patch('certificats/{certificat}/statut', [CertificatController::class, 'updateStatut']);
    });

    // ================================================
    // MANAGER UNIQUEMENT (validation de quizzes)
    // ================================================
    Route::middleware('role:MANAGER')->group(function () {
        Route::post('/quiz-validations', [QuizValidationController::class, 'store']);
    });

    // ================================================
    // MANAGER + lecture validations
    // ================================================
    Route::middleware('role:ADMIN,MANAGER')->group(function () {
        Route::get('/quiz-validations', [QuizValidationController::class, 'index']);
    });

    // ================================================
    // FORMATEUR (création de quizzes et questions)
    // ================================================
    Route::middleware('role:FORMATEUR')->group(function () {
        Route::apiResource('quizzes', QuizController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('questions', QuestionController::class)->only(['store', 'update', 'destroy']);
    });

    // ================================================
    // TOUS LES AUTHENTIFIÉS (lecture)
    // ================================================

    // Lecture spécialités, compétences, formations (pour tous)
    Route::get('/specialites', [SpecialiteController::class, 'index']);
    Route::get('/specialites/{specialite}', [SpecialiteController::class, 'show']);
    Route::get('/competences', [CompetenceController::class, 'index']);
    Route::get('/formations', [FormationController::class, 'index']);
    Route::get('/formations/{formation}', [FormationController::class, 'show']);

    // Lecture quizzes (tous peuvent voir les quizzes VALIDE)
    Route::get('/quizzes', [QuizController::class, 'index']);
    Route::get('/quizzes/{quiz}', [QuizController::class, 'show']);
    Route::get('/questions', [QuestionController::class, 'index']);
    Route::get('/questions/{question}', [QuestionController::class, 'show']);

    // ================================================
    // USER (passer des quizzes)
    // ================================================
    Route::middleware('role:USER')->group(function () {
        // Tentatives
        Route::get('/tentatives', [TentativeController::class, 'index']);
        Route::post('/tentatives', [TentativeController::class, 'store']);
        Route::get('/tentatives/{tentative}', [TentativeController::class, 'show']);
        Route::post('/tentatives/{tentative}/reponses', [TentativeController::class, 'submitReponse']);
        Route::post('/tentatives/{tentative}/terminer', [TentativeController::class, 'terminer']);

        // Certificats (mes certificats)
        Route::get('/mes-certificats', function (Illuminate\Http\Request $request) {
            return response()->json(
                $request->user()->certificats()->with('specialite')->get()
            );
        });

        // Recommandations
        Route::get('/mes-recommandations', function (Illuminate\Http\Request $request) {
            return response()->json(
                $request->user()->recommandations()->with(['competence', 'quizIa'])->get()
            );
        });
    });
});