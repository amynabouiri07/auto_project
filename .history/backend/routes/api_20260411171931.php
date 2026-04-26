<?php

use App\Http\Controllers\AnswerController;
use App\Http\Controllers\AttemptAnswerController;
use App\Http\Controllers\AttemptController;
use App\Http\Controllers\ExamConfigController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizValidationController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResource('users', UserController::class);
Route::apiResource('trainings', TrainingController::class);
Route::apiResource('quizzes', QuizController::class);
Route::apiResource('quiz-validations', QuizValidationController::class);
Route::apiResource('exam-configs', ExamConfigController::class);
Route::apiResource('attempts', AttemptController::class);
Route::apiResource('questions', QuestionController::class);
Route::apiResource('answers', AnswerController::class);

Route::get('attempt-answers', [AttemptAnswerController::class, 'index']);
Route::post('attempt-answers', [AttemptAnswerController::class, 'store']);
Route::get('attempt-answers/{id_attempt}/{id_question}', [AttemptAnswerController::class, 'show']);
Route::put('attempt-answers/{id_attempt}/{id_question}', [AttemptAnswerController::class, 'update']);
Route::patch('attempt-answers/{id_attempt}/{id_question}', [AttemptAnswerController::class, 'update']);
Route::delete('attempt-answers/{id_attempt}/{id_question}', [AttemptAnswerController::class, 'destroy']);

