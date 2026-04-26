<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

abstract class ApiResourceController extends Controller
{
    protected string $modelClass;

    protected array $with = [];

    public function index(): JsonResponse
    {
        $modelClass = $this->modelClass;

        return response()->json($modelClass::with($this->with)->get());
    }

    public function show(int|string $id): JsonResponse
    {
        return response()->json($this->resolveModel($id));
    }

    public function store(Request $request): JsonResponse
    {
        $modelClass = $this->modelClass;
        $model = $modelClass::create($request->validate($this->rules()));

        return response()->json($model->fresh()->load($this->with), 201);
    }

    public function update(Request $request, int|string $id): JsonResponse
    {
        $model = $this->resolveModel($id);
        $model->fill($request->validate($this->updateRules($model)));
        $model->save();

        return response()->json($model->fresh()->load($this->with));
    }

    public function destroy(int|string $id): JsonResponse
    {
        $model = $this->resolveModel($id);
        $model->delete();

        return response()->json(['message' => 'Resource deleted successfully.']);
    }

    protected function resolveModel(int|string $id): Model
    {
        $modelClass = $this->modelClass;

        return $modelClass::with($this->with)->findOrFail($id);
    }

    protected function rules(?Model $model = null): array
    {
        return [];
    }

    protected function updateRules(?Model $model = null): array
    {
        $rules = [];

        foreach ($this->rules($model) as $field => $fieldRules) {
            $normalizedRules = is_array($fieldRules)
                ? $fieldRules
                : explode('|', $fieldRules);

            $normalizedRules = array_values(array_filter(
                $normalizedRules,
                static fn (mixed $rule): bool => $rule !== 'required'
            ));

            array_unshift($normalizedRules, 'sometimes');
            $rules[$field] = $normalizedRules;
        }

        return $rules;
    }
}
