<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        return Quiz::with(['training', 'creator', 'validator'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'difficulte' => 'required|string|max:50',
            'temps_limite' => 'required|integer|min:0',
            'statut' => 'required|in:DRAFT,PENDING,VALIDATED',
            'id_training' => 'nullable|exists:trainings,id_training',
            'created_by' => 'required|exists:users,id_user',
            'validated_by' => 'nullable|exists:users,id_user',
        ]);

        return Quiz::create($data);
    }

    public function show(Quiz $quiz)
    {
        return $quiz->load(['training', 'creator', 'validator']);
    }

    public function update(Request $request, Quiz $quiz)
    {
        $data = $request->validate([
            'titre' => 'sometimes|string|max:255',
            'difficulte' => 'sometimes|string|max:50',
            'temps_limite' => 'sometimes|integer|min:0',
            'statut' => 'sometimes|in:DRAFT,PENDING,VALIDATED',
            'id_training' => 'nullable|exists:trainings,id_training',
            'created_by' => 'sometimes|exists:users,id_user',
            'validated_by' => 'nullable|exists:users,id_user',
        ]);

        $quiz->update($data);

        return $quiz;
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();

        return response()->noContent();
    }
}
