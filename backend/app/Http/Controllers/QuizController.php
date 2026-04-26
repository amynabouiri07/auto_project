<?php
// app/Http/Controllers/QuizController.php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $query = Quiz::with(['createur', 'specialite', 'formation']);

        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }
        if ($request->has('id_specialite')) {
            $query->where('id_specialite', $request->id_specialite);
        }

        return response()->json($query->paginate(15));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titre'           => 'required|string|max:150',
            'description'     => 'nullable|string',
            'difficulte'      => 'required|integer|between:1,7',
            'duree_minutes'   => 'required|integer|min:1',
            'nb_questions_min' => 'integer|min:1',
            'est_quiz_ia'     => 'boolean',
            'id_formation'    => 'nullable|exists:formations,id_formation',
            'id_specialite'   => 'required|exists:specialites,id_specialite',
            'created_by'      => 'required|exists:users,id_user',
        ]);

        $quiz = Quiz::create($data);
        return response()->json($quiz->load('createur'), 201);
    }

    public function show(Quiz $quiz)
    {
        return response()->json(
            $quiz->load(['createur', 'validateur', 'specialite', 'formation', 'questions.options'])
        );
    }

    public function update(Request $request, Quiz $quiz)
    {
        $data = $request->validate([
            'titre'         => 'sometimes|string|max:150',
            'description'   => 'nullable|string',
            'difficulte'    => 'sometimes|integer|between:1,7',
            'duree_minutes' => 'sometimes|integer|min:1',
            'statut'        => 'sometimes|in:DRAFT,EN_ATTENTE,VALIDE,REFUSE',
            'validated_by'  => 'nullable|exists:users,id_user',
        ]);

        $quiz->update($data);
        return response()->json($quiz);
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        return response()->json(['message' => 'Quiz supprimé']);
    }
}