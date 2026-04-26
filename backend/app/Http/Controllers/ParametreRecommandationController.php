<?php
// app/Http/Controllers/ParametreRecommandationController.php

namespace App\Http\Controllers;

use App\Models\ParametreRecommandation;
use Illuminate\Http\Request;

class ParametreRecommandationController extends Controller
{
    public function show()
    {
        $param = ParametreRecommandation::first();
        return response()->json($param);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'seuil_reussite_quiz'     => 'numeric|between:0,100',
            'seuil_lacune_competence' => 'numeric|between:0,100',
            'pct_question_lacune'     => 'integer|between:0,100',
            'pct_question_validation' => 'integer|between:0,100',
            'nb_min_question_ia'      => 'integer|min:1',
            'nb_max_question_ia'      => 'integer|min:1',
            'retour_niveau_inferieur' => 'boolean',
        ]);

        $param = ParametreRecommandation::firstOrFail();
        $param->update($data);
        return response()->json($param);
    }
}