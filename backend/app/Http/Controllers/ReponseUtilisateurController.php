<?php

namespace App\Http\Controllers;

use App\Models\ReponseUtilisateur;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ReponseUtilisateurController extends ApiResourceController
{
    protected string $modelClass = ReponseUtilisateur::class;

    protected array $with = ['tentative', 'question', 'optionChoisie'];

    protected function rules(?Model $model = null): array
    {
        $responseId = $model?->getKey();

        return [
            'id_tentative' => ['required', 'integer', 'exists:tentatives,id_tentative'],
            'id_question' => [
                'required',
                'integer',
                'exists:questions,id_question',
                Rule::unique('reponse_utilisateurs', 'id_question')
                    ->where(fn ($query) => $query->where('id_tentative', request('id_tentative', $model?->id_tentative)))
                    ->ignore($responseId, 'id_reponse'),
            ],
            'id_option_choisie' => ['required', 'integer', 'exists:option_reponses,id_option'],
            'date_reponse' => ['nullable', 'date'],
        ];
    }
}
