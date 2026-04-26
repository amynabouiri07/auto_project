<?php
// app/Http/Controllers/RecommandationController.php

namespace App\Http\Controllers;

use App\Models\Recommandation;
use Illuminate\Http\Request;

class RecommandationController extends Controller
{
    public function index(Request $request)
    {
        $query = Recommandation::with(['user', 'competence', 'quizIa']);
        if ($request->has('id_user')) {
            $query->where('id_user', $request->id_user);
        }
        return response()->json($query->paginate(15));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_user'       => 'required|exists:users,id_user',
            'id_competence' => 'required|exists:competences,id_competence',
            'taux_reussite' => 'required|numeric|between:0,100',
            'suggestion'    => 'required|string',
            'id_quiz_ia'    => 'nullable|exists:quizzes,id_quiz',
        ]);

        $reco = Recommandation::create($data);
        return response()->json($reco, 201);
    }
}