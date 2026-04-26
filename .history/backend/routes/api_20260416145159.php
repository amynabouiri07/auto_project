<?php

use App\Http\Controllers\CertificatController;
use App\Http\Controllers\CompetenceController;
use App\Http\Controllers\FormateurSpecialiteController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\HistoriqueLacuneController;
use App\Http\Controllers\NiveauCritereController;
use App\Http\Controllers\OptionReponseController;
use App\Http\Controllers\ParametreRecommandationController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\RecommandationController;
use App\Http\Controllers\ReponseUtilisateurController;
use App\Http\Controllers\SpecialiteController;
use App\Http\Controllers\TentativeController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\UtilisateurSpecialiteController;
use App\Http\Controllers\ValidationQuizController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::apiResource('posts', PostController::class);
Route::apiResource('utilisateurs', UtilisateurController::class);
Route::apiResource('specialites', SpecialiteController::class);
Route::apiResource('competences', CompetenceController::class);
Route::apiResource('formations', FormationController::class);
Route::apiResource('quiz', QuizController::class);
Route::apiResource('questions', QuestionController::class);
Route::apiResource('option-reponses', OptionReponseController::class);
Route::apiResource('tentatives', TentativeController::class);
Route::apiResource('reponse-utilisateurs', ReponseUtilisateurController::class);
Route::apiResource('validation-quiz', ValidationQuizController::class);
Route::apiResource('certificats', CertificatController::class);
Route::apiResource('parametre-recommandations', ParametreRecommandationController::class);
Route::apiResource('niveau-criteres', NiveauCritereController::class);
Route::apiResource('historique-lacunes', HistoriqueLacuneController::class);
Route::apiResource('recommandations', RecommandationController::class);

Route::get('utilisateur-specialites', [UtilisateurSpecialiteController::class, 'index']);
Route::post('utilisateur-specialites', [UtilisateurSpecialiteController::class, 'store']);
Route::get('utilisateur-specialites/{id_user}/{id_specialite}', [UtilisateurSpecialiteController::class, 'show']);
Route::put('utilisateur-specialites/{id_user}/{id_specialite}', [UtilisateurSpecialiteController::class, 'update']);
Route::patch('utilisateur-specialites/{id_user}/{id_specialite}', [UtilisateurSpecialiteController::class, 'update']);
Route::delete('utilisateur-specialites/{id_user}/{id_specialite}', [UtilisateurSpecialiteController::class, 'destroy']);

Route::get('formateur-specialites', [FormateurSpecialiteController::class, 'index']);
Route::post('formateur-specialites', [FormateurSpecialiteController::class, 'store']);
Route::get('formateur-specialites/{id_formateur}/{id_specialite}', [FormateurSpecialiteController::class, 'show']);
Route::put('formateur-specialites/{id_formateur}/{id_specialite}', [FormateurSpecialiteController::class, 'update']);
Route::patch('formateur-specialites/{id_formateur}/{id_specialite}', [FormateurSpecialiteController::class, 'update']);
Route::delete('formateur-specialites/{id_formateur}/{id_specialite}', [FormateurSpecialiteController::class, 'destroy']);


Route::get('/test', function(){return response()->json(['message' => 'API is working!']);});
