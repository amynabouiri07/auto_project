<?php

namespace App\Http\Controllers;

use App\Models\ExamConfig;
use Illuminate\Http\Request;

class ExamConfigController extends Controller
{
    public function index()
    {
        return ExamConfig::with(['quiz', 'creator'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_quiz' => 'required|exists:quizzes,id_quiz',
            'nombre_questions' => 'required|integer|min:1',
            'temps_limite' => 'required|integer|min:0',
            'mode' => 'required|in:FIXED,ADAPTIVE',
            'score_minimum' => 'required|numeric|min:0',
            'created_by' => 'required|exists:users,id_user',
        ]);

        return ExamConfig::create($data);
    }

    public function show(ExamConfig $examConfig)
    {
        return $examConfig->load(['quiz', 'creator']);
    }

    public function update(Request $request, ExamConfig $examConfig)
    {
        $data = $request->validate([
            'id_quiz' => 'sometimes|exists:quizzes,id_quiz',
            'nombre_questions' => 'sometimes|integer|min:1',
            'temps_limite' => 'sometimes|integer|min:0',
            'mode' => 'sometimes|in:FIXED,ADAPTIVE',
            'score_minimum' => 'sometimes|numeric|min:0',
            'created_by' => 'sometimes|exists:users,id_user',
        ]);

        $examConfig->update($data);

        return $examConfig;
    }

    public function destroy(ExamConfig $examConfig)
    {
        $examConfig->delete();

        return response()->noContent();
    }
}
