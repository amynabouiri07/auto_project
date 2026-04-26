<?php

namespace App\Http\Controllers;

use App\Models\UtilisateurSpecialite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UtilisateurSpecialiteController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            UtilisateurSpecialite::with(['utilisateur', 'specialite'])->get()
        );
    }

    public function show(int $id_user, int $id_specialite): JsonResponse
    {
        return response()->json($this->resolveRecord($id_user, $id_specialite));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id_user' => ['required', 'integer', 'exists:users,id_user'],
            'id_specialite' => ['required', 'integer', 'exists:specialites,id_specialite'],
            'niveau_actuel' => ['required', 'integer', 'min:1'],
            'progression_pourcentage' => ['required', 'numeric', 'between:0,100'],
            'date_inscription' => ['nullable', 'date'],
        ]);

        $existing = UtilisateurSpecialite::query()
            ->where('id_user', $data['id_user'])
            ->where('id_specialite', $data['id_specialite'])
            ->first();

        if ($existing !== null) {
            return response()->json([
                'message' => 'This utilisateur_specialite record already exists.',
            ], 422);
        }

        $record = UtilisateurSpecialite::create($data);

        return response()->json(
            $record->fresh()->load(['utilisateur', 'specialite']),
            201
        );
    }

    public function update(Request $request, int $id_user, int $id_specialite): JsonResponse
    {
        $record = $this->resolveRecord($id_user, $id_specialite, false);

        $data = $request->validate([
            'niveau_actuel' => ['sometimes', 'integer', 'min:1'],
            'progression_pourcentage' => ['sometimes', 'numeric', 'between:0,100'],
            'date_inscription' => ['sometimes', 'nullable', 'date'],
        ]);

        $record->fill($data);
        $record->save();

        return response()->json($record->fresh()->load(['utilisateur', 'specialite']));
    }

    public function destroy(int $id_user, int $id_specialite): JsonResponse
    {
        $record = $this->resolveRecord($id_user, $id_specialite, false);
        $record->delete();

        return response()->json(['message' => 'Resource deleted successfully.']);
    }

    protected function resolveRecord(int $id_user, int $id_specialite, bool $withRelations = true): UtilisateurSpecialite
    {
        $query = UtilisateurSpecialite::query()
            ->where('id_user', $id_user)
            ->where('id_specialite', $id_specialite);

        if ($withRelations) {
            $query->with(['utilisateur', 'specialite']);
        }

        return $query->firstOrFail();
    }
}
