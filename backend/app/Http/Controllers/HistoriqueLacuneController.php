<?php

namespace App\Http\Controllers;

use App\Models\HistoriqueLacune;
use Illuminate\Database\Eloquent\Model;

class HistoriqueLacuneController extends ApiResourceController
{
    protected string $modelClass = HistoriqueLacune::class;

    protected array $with = ['utilisateur', 'competence', 'tentative'];

    protected function rules(?Model $model = null): array
    {
        return [
            'id_user' => ['required', 'integer', 'exists:users,id_user'],
            'id_competence' => ['required', 'integer', 'exists:competences,id_competence'],
            'id_tentative' => ['required', 'integer', 'exists:tentatives,id_tentative'],
            'taux_reussite' => ['required', 'numeric', 'between:0,100'],
            'date_detection' => ['nullable', 'date'],
        ];
    }
}
