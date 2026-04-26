<?php
// app/Http/Controllers/NiveauCritereController.php

namespace App\Http\Controllers;

use App\Models\NiveauCritere;
use Illuminate\Http\Request;

class NiveauCritereController extends Controller
{
    public function index(Request $request)
    {
        $query = NiveauCritere::with('specialite');
        if ($request->has('id_specialite')) {
            $query->where('id_specialite', $request->id_specialite)->orderBy('niveau');
        }
        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_specialite'   => 'required|exists:specialites,id_specialite',
            'niveau'          => 'required|integer|min:1',
            'score_min_requis' => 'required|numeric|between:0,100',
            'nb_quiz_requis'  => 'integer|min:1',
            'description'     => 'nullable|string',
        ]);

        $critere = NiveauCritere::create($data);
        return response()->json($critere, 201);
    }

    public function update(Request $request, NiveauCritere $niveauCritere)
    {
        $data = $request->validate([
            'score_min_requis' => 'sometimes|numeric|between:0,100',
            'nb_quiz_requis'   => 'sometimes|integer|min:1',
            'description'      => 'nullable|string',
        ]);

        $niveauCritere->update($data);
        return response()->json($niveauCritere);
    }
}