<?php
// app/Http/Controllers/FormationController.php

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    public function index()
    {
        return response()->json(Formation::with('specialite')->paginate(15));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titre'         => 'required|string|max:150',
            'description'   => 'nullable|string',
            'id_specialite' => 'required|exists:specialites,id_specialite',
        ]);

        $formation = Formation::create($data);
        return response()->json($formation, 201);
    }

    public function show(Formation $formation)
    {
        return response()->json($formation->load('specialite', 'quizzes'));
    }

    public function update(Request $request, Formation $formation)
    {
        $data = $request->validate([
            'titre'       => 'sometimes|string|max:150',
            'description' => 'nullable|string',
        ]);

        $formation->update($data);
        return response()->json($formation);
    }

    public function destroy(Formation $formation)
    {
        $formation->delete();
        return response()->json(['message' => 'Formation supprimée']);
    }
}