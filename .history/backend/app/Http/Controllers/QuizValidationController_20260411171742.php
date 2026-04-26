<?php

namespace App\Http\Controllers;

use App\Models\QuizValidation;
use Illuminate\Http\Request;

class QuizValidationController extends Controller
{
    public function index()
    {
        return QuizValidation::with(['quiz', 'manager'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_quiz' => 'required|exists:quizzes,id_quiz',
            'id_manager' => 'required|exists:users,id_user',
            'statut' => 'required|in:APPROVED,REJECTED',
            'commentaire' => 'nullable|string',
            'date_validation' => 'nullable|date',
        ]);

        return QuizValidation::create($data);
    }

    public function show(QuizValidation $quizValidation)
    {
        return $quizValidation->load(['quiz', 'manager']);
    }

    public function update(Request $request, QuizValidation $quizValidation)
    {
        $data = $request->validate([
            'id_quiz' => 'sometimes|exists:quizzes,id_quiz',
            'id_manager' => 'sometimes|exists:users,id_user',
            'statut' => 'sometimes|in:APPROVED,REJECTED',
            'commentaire' => 'nullable|string',
            'date_validation' => 'nullable|date',
        ]);

        $quizValidation->update($data);

        return $quizValidation;
    }

    public function destroy(QuizValidation $quizValidation)
    {
        $quizValidation->delete();

        return response()->noContent();
    }
}
