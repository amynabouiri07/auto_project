<?php

namespace App\Http\Controllers;

use App\Models\OptionReponse;
use Illuminate\Database\Eloquent\Model;

class OptionReponseController extends ApiResourceController
{
    protected string $modelClass = OptionReponse::class;

    protected array $with = ['question'];

    protected function rules(?Model $model = null): array
    {
        return [
            'id_question' => ['required', 'integer', 'exists:questions,id_question'],
            'texte' => ['required', 'string'],
            'est_correct' => ['required', 'boolean'],
            'ordre' => ['required', 'integer', 'min:1'],
        ];
    }
}
