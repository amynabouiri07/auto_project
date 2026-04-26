<?php
// app/Http/Controllers/QuestionController.php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\OptionReponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $query = Question::with(['competence', 'options']);
        if ($request->has('id_quiz')) {
            $query->where('id_quiz', $request->id_quiz)->orderBy('ordre');
        }
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_quiz'            => 'required|exists:quizzes,id_quiz',
            'id_competence'      => 'required|exists:competences,id_competence',
            'enonce'             => 'required|string',
            'type'               => 'in:QCM,VRAI_FAUX',
            'difficulte'         => 'required|integer|between:0,8',
            'poids_pourcentage'  => 'required|numeric|between:0,30',
            'ordre'              => 'required|integer|min:1',
            'options'            => 'required|array|min:2',
            'options.*.texte'    => 'required|string',
            'options.*.est_correct' => 'required|boolean',
            'options.*.ordre'    => 'required|integer',
        ]);

        return DB::transaction(function () use ($data) {
            $question = Question::create(collect($data)->except('options')->toArray());

            foreach ($data['options'] as $opt) {
                OptionReponse::create([
                    'id_question' => $question->id_question,
                    'texte'       => $opt['texte'],
                    'est_correct' => $opt['est_correct'],
                    'ordre'       => $opt['ordre'],
                ]);
            }

            return response()->json($question->load('options'), 201);
        });
    }

    public function show(Question $question)
    {
        return response()->json($question->load('options', 'competence'));
    }

    public function update(Request $request, Question $question)
    {
        $data = $request->validate([
            'enonce'            => 'sometimes|string',
            'difficulte'        => 'sometimes|integer|between:0,8',
            'poids_pourcentage' => 'sometimes|numeric|between:0,30',
            'ordre'             => 'sometimes|integer|min:1',
        ]);

        $question->update($data);
        return response()->json($question);
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return response()->json(['message' => 'Question supprimée']);
    }
}