<?php
// app/Http/Controllers/QuizValidationController.php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizValidation;
use Illuminate\Http\Request;

class QuizValidationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_quiz'      => 'required|exists:quizzes,id_quiz',
            'id_manager'   => 'required|exists:users,id_user',
            'commentaire'  => 'nullable|string',
            'decision'     => 'required|in:VALIDE,REFUSE',
        ]);

        $validation = QuizValidation::create($data);

        // Mettre à jour le statut du quiz
        $quiz = Quiz::find($data['id_quiz']);
        $quiz->update([
            'statut'       => $data['decision'] === 'VALIDE' ? 'VALIDE' : 'REFUSE',
            'validated_by' => $data['id_manager'],
        ]);

        return response()->json($validation->load('quiz', 'manager'), 201);
    }

    public function index(Request $request)
    {
        $query = QuizValidation::with(['quiz', 'manager']);
        if ($request->has('id_quiz')) {
            $query->where('id_quiz', $request->id_quiz);
        }
        return response()->json($query->paginate(15));
    }
}