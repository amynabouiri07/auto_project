<?php

namespace App\Http\Controllers;

use App\Models\FormateurSpecialite;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FormateurSpecialiteController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            FormateurSpecialite::with(['formateur', 'specialite'])->get()
        );
    }

    public function show(int $id_formateur, int $id_specialite): JsonResponse
    {
        return response()->json($this->resolveRecord($id_formateur, $id_specialite));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id_formateur' => ['required', 'integer', 'exists:users,id_user'],
            'id_specialite' => ['required', 'integer', 'exists:specialites,id_specialite'],
            'nbr_quiz' => ['required', 'integer', 'min:0'],
        ]);

        $existing = FormateurSpecialite::query()
            ->where('id_formateur', $data['id_formateur'])
            ->where('id_specialite', $data['id_specialite'])
            ->first();

        if ($existing !== null) {
            return response()->json([
                'message' => 'This formateur_specialite record already exists.',
            ], 422);
        }

        $record = FormateurSpecialite::create($data);

        return response()->json(
            $record->fresh()->load(['formateur', 'specialite']),
            201
        );
    }

    public function update(Request $request, int $id_formateur, int $id_specialite): JsonResponse
    {
        $record = $this->resolveRecord($id_formateur, $id_specialite, false);

        $data = $request->validate([
            'nbr_quiz' => ['sometimes', 'integer', 'min:0'],
        ]);

        $record->fill($data);
        $record->save();

        return response()->json($record->fresh()->load(['formateur', 'specialite']));
    }

    public function destroy(int $id_formateur, int $id_specialite): JsonResponse
    {
        $record = $this->resolveRecord($id_formateur, $id_specialite, false);
        $record->delete();

        return response()->json(['message' => 'Resource deleted successfully.']);
    }

    protected function resolveRecord(int $id_formateur, int $id_specialite, bool $withRelations = true): FormateurSpecialite
    {
        $query = FormateurSpecialite::query()
            ->where('id_formateur', $id_formateur)
            ->where('id_specialite', $id_specialite);

        if ($withRelations) {
            $query->with(['formateur', 'specialite']);
        }

        return $query->firstOrFail();
    }
}
