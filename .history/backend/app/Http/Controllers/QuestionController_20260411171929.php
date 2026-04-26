<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index()
    {
        return Question::with('quiz')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_quiz' => 'required|exists:quizzes,id_quiz',
            'enonce' => 'required|string',
            'type' => 'required|in:MULTIPLE_CHOICE,SINGLE_CHOICE,TEXT',
            'points' => 'required|numeric|min:0',
        ]);

        return Question::create($data);
    }

    public function show(Question $question)
    {
        return $question->load('quiz');
    }

    public function update(Request $request, Question $question)
    {
        $data = $request->validate([
            'id_quiz' => 'sometimes|exists:quizzes,id_quiz',
            'enonce' => 'sometimes|string',
            'type' => 'sometimes|in:MULTIPLE_CHOICE,SINGLE_CHOICE,TEXT',
            'points' => 'sometimes|numeric|min:0',
        ]);

        $question->update($data);

        return $question;
    }

    public function destroy(Question $question)
    {
        $question->delete();

        return response()->noContent();
    }
}
