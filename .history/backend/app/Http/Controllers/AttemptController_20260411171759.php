<?php

namespace App\Http\Controllers;

use App\Models\Attempt;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    public function index()
    {
        return Attempt::with(['user', 'quiz', 'answers'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'id_quiz' => 'required|exists:quizzes,id_quiz',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'score_total' => 'nullable|numeric|min:0',
            'statut' => 'required|in:IN_PROGRESS,COMPLETED,FAILED,PASSED',
            'temps_total' => 'nullable|integer|min:0',
        ]);

        return Attempt::create($data);
    }

    public function show(Attempt $attempt)
    {
        return $attempt->load(['user', 'quiz', 'answers']);
    }

    public function update(Request $request, Attempt $attempt)
    {
        $data = $request->validate([
            'id_user' => 'sometimes|exists:users,id_user',
            'id_quiz' => 'sometimes|exists:quizzes,id_quiz',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
            'score_total' => 'nullable|numeric|min:0',
            'statut' => 'sometimes|in:IN_PROGRESS,COMPLETED,FAILED,PASSED',
            'temps_total' => 'nullable|integer|min:0',
        ]);

        $attempt->update($data);

        return $attempt;
    }

    public function destroy(Attempt $attempt)
    {
        $attempt->delete();

        return response()->noContent();
    }
}
