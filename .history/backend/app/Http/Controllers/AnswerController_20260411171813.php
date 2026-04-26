<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    public function index()
    {
        return Answer::with('question')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_question' => 'required|exists:questions,id_question',
            'texte' => 'required|string',
            'is_correct' => 'boolean',
        ]);

        return Answer::create($data);
    }

    public function show(Answer $answer)
    {
        return $answer->load('question');
    }

    public function update(Request $request, Answer $answer)
    {
        $data = $request->validate([
            'id_question' => 'sometimes|exists:questions,id_question',
            'texte' => 'sometimes|string',
            'is_correct' => 'sometimes|boolean',
        ]);

        $answer->update($data);

        return $answer;
    }

    public function destroy(Answer $answer)
    {
        $answer->delete();

        return response()->noContent();
    }
}
