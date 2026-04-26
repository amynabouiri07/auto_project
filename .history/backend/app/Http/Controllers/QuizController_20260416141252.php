<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class QuizController extends ApiResourceController
{
    protected string $modelClass = Quiz::class;

    protected array $with = ['formation', 'specialite', 'createur', 'validateur'];

    protected function rules(?Model $model = null): array
    {
        return [
            'titre' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'difficulte' => ['required', 'integer', 'between:1,7'],
            'duree_minutes' => ['required', 'integer', 'min:1'],
            'nb_questions_min' => ['required', 'integer', 'min:1'],
            'statut' => ['required', Rule::in(['DRAFT', 'EN_ATTENTE', 'VALIDE', 'REFUSE'])],
            'est_quiz_ia' => ['required', 'boolean'],
            'id_formation' => ['nullable', 'integer', 'exists:formations,id_formation'],
            'id_specialite' => ['required', 'integer', 'exists:specialites,id_specialite'],
            'created_by' => ['required', 'integer', 'exists:users,id_user'],
            'validated_by' => ['nullable', 'integer', 'exists:users,id_user'],
        ];
    }
}



Imane, [16/04/2026 2:11 PM]
<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class QuizController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Quiz::with(['formation', 'specialite', 'createdBy', 'validatedBy']);

        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }

        if ($request->has('id_specialite')) {
            $query->where('id_specialite', $request->id_specialite);
        }

        if ($request->has('id_formation')) {
            $query->where('id_formation', $request->id_formation);
        }

        if ($request->has('est_quiz_ia')) {
            $query->where('est_quiz_ia', filter_var($request->est_quiz_ia, FILTER_VALIDATE_BOOLEAN));
        }

        return response()->json($query->get());
    }

    public function show(int $id): JsonResponse
    {
        $quiz = Quiz::with(['formation', 'specialite', 'createdBy', 'validatedBy', 'questions'])->findOrFail($id);
        return response()->json($quiz);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'titre'              => 'required|string|max:150',
            'description'        => 'nullable|string',
            'difficulte'         => 'required|integer|between:1,7',
            'duree_minutes'      => 'required|integer|min:1',
            'nb_questions_min'   => 'sometimes|integer|min:1',
            'statut'             => ['sometimes', Rule::in(['DRAFT', 'EN_ATTENTE', 'VALIDE', 'REFUSE'])],
            'est_quiz_ia'        => 'sometimes|boolean',
            'id_formation'       => 'nullable|integer|exists:formations,id_formation',
            'id_specialite'      => 'required|integer|exists:specialites,id_specialite',
            'created_by'         => 'required|integer|exists:users,id_user',
        ]);

        $quiz = Quiz::create($validated);

        return response()->json($quiz->load(['formation', 'specialite', 'createdBy']), 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $quiz = Quiz::findOrFail($id);

        $validated = $request->validate([
            'titre'              => 'sometimes|string|max:150',
            'description'        => 'nullable|string',
            'difficulte'         => 'sometimes|integer|between:1,7',
            'duree_minutes'      => 'sometimes|integer|min:1',
            'nb_questions_min'   => 'sometimes|integer|min:1',
            'id_formation'       => 'nullable|integer|exists:formations,id_formation',
            'id_specialite'      => 'sometimes|integer|exists:specialites,id_specialite',
        ]);

        $quiz->update($validated);

        return response()->json($quiz->load(['formation', 'specialite', 'createdBy']));
    }

    public function destroy(int $id): JsonResponse
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->delete();

        return response()->json(['message' => 'Quiz supprimé avec succès.']);
    }

    public function soumettre(int $id): JsonResponse
    {
        $quiz = Quiz::findOrFail($id);

        if ($quiz->statut !== 'DRAFT') {
            return response()->json(['message' => 'Seul un quiz en brouillon peut être soumis.'], 422);
        }

        $quiz->update(['statut' => 'EN_ATTENTE']);

        return response()->json(['message' => 'Quiz soumis pour validation.', 'quiz' => $quiz]);
    }

    public function valider(Request $request, int $id): JsonResponse
    {
        $quiz = Quiz::findOrFail($id);

        $validated = $request->validate([
            'validated_by' => 'required|integer|exists:users,id_user',
            'decision'     => ['required', Rule::in(['VALIDE', 'REFUSE'])],
            'commentaire'  => 'nullable|string',
        ]);

        $quiz->update([
            'statut'       => $validated['decision'],
            'validated_by' => $validated['validated_by'],
        ]);

Imane, [16/04/2026 2:11 PM]
// Créer une entrée dans quiz_validations
        \App\Models\QuizValidation::create([
            'id_quiz'      => $id,
            'id_manager'   => $validated['validated_by'],
            'commentaire'  => $validated['commentaire'] ?? null,
            'decision'     => $validated['decision'],
        ]);

        return response()->json(['message' => 'Quiz ' . strtolower($validated['decision']) . '.', 'quiz' => $quiz]);
    }

    public function questions(int $id): JsonResponse
    {
        $quiz = Quiz::with('questions.optionReponses')->findOrFail($id);
        return response()->json($quiz->questions);
    }
}
