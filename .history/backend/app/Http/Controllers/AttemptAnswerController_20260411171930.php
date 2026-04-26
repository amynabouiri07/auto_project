<?php

namespace App\Http\Controllers;

use App\Models\AttemptAnswer;
use Illuminate\Http\Request;

class AttemptAnswerController extends Controller
{
    public function index()
    {
        return AttemptAnswer::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_attempt' => 'required|exists:attempts,id_attempt',
            'id_question' => 'required|exists:questions,id_question',
            'id_answer' => 'nullable|exists:answers,id_answer',
            'reponse_texte' => 'nullable|string',
            'score_obtenu' => 'nullable|numeric|min:0',
            'temps_reponse' => 'nullable|integer|min:0',
        ]);

        return AttemptAnswer::create($data);
    }

    public function show($id_attempt, $id_question)
    {
        return AttemptAnswer::where('id_attempt', $id_attempt)
            ->where('id_question', $id_question)
            ->firstOrFail();
    }

    public function update(Request $request, $id_attempt, $id_question)
    {
        $attemptAnswer = AttemptAnswer::where('id_attempt', $id_attempt)
            ->where('id_question', $id_question)
            ->firstOrFail();

        $data = $request->validate([
            'id_answer' => 'nullable|exists:answers,id_answer',
            'reponse_texte' => 'nullable|string',
            'score_obtenu' => 'nullable|numeric|min:0',
            'temps_reponse' => 'nullable|integer|min:0',
        ]);

        $attemptAnswer->update($data);

        return $attemptAnswer;
    }

    public function destroy($id_attempt, $id_question)
    {
        $attemptAnswer = AttemptAnswer::where('id_attempt', $id_attempt)
            ->where('id_question', $id_question)
            ->firstOrFail();

        $attemptAnswer->delete();

        return response()->noContent();
    }
}
