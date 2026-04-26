<?php
// app/Http/Controllers/CompetenceController.php

namespace App\Http\Controllers;

use App\Models\Competence;
use Illuminate\Http\Request;

class CompetenceController extends Controller
{
    public function index(Request $request)
    {
        $query = Competence::with('specialite');
        if ($request->has('id_specialite')) {
            $query->where('id_specialite', $request->id_specialite);
        }
        return response()->json($query->paginate(15));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_specialite' => 'required|exists:specialites,id_specialite',
            'nom'           => 'required|string|max:100',
            'description'   => 'nullable|string',
        ]);

        $competence = Competence::create($data);
        return response()->json($competence, 201);
    }

    public function show(Competence $competence)
    {
        return response()->json($competence->load('specialite'));
    }

    public function update(Request $request, Competence $competence)
    {
        $data = $request->validate([
            'nom'         => 'sometimes|string|max:100',
            'description' => 'nullable|string',
        ]);

        $competence->update($data);
        return response()->json($competence);
    }

    public function destroy(Competence $competence)
    {
        $competence->delete();
        return response()->json(['message' => 'Compétence supprimée']);
    }
}