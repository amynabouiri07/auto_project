<?php
// app/Http/Controllers/SpecialiteController.php

namespace App\Http\Controllers;

use App\Models\Specialite;
use Illuminate\Http\Request;

class SpecialiteController extends Controller
{
    public function index()
    {
        return response()->json(Specialite::with('competences')->paginate(15));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'         => 'required|string|max:100',
            'description' => 'nullable|string',
            'niveaux_max' => 'integer|min:1',
        ]);

        $specialite = Specialite::create($data);
        return response()->json($specialite, 201);
    }

    public function show(Specialite $specialite)
    {
        return response()->json($specialite->load('competences', 'formations', 'niveauCriteres'));
    }

    public function update(Request $request, Specialite $specialite)
    {
        $data = $request->validate([
            'nom'         => 'sometimes|string|max:100',
            'description' => 'nullable|string',
            'niveaux_max' => 'sometimes|integer|min:1',
        ]);

        $specialite->update($data);
        return response()->json($specialite);
    }

    public function destroy(Specialite $specialite)
    {
        $specialite->delete();
        return response()->json(['message' => 'Spécialité supprimée']);
    }
}