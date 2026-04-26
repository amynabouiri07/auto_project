<?php
// app/Http/Controllers/TentativeController.php

namespace App\Http\Controllers;

use App\Models\Tentative;
use App\Models\ReponseUtilisateur;
use Illuminate\Http\Request;

class TentativeController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_user' => 'required|exists:users,id_user',
            'id_quiz' => 'required|exists:quizzes,id_quiz',
        ]);

        $numero = Tentative::where('id_user', $data['id_user'])
                    ->where('id_quiz', $data['id_quiz'])
                    ->count() + 1;

        $tentative = Tentative::create(array_merge($data, [
            'numero_tentative' => $numero,
        ]));

        return response()->json($tentative, 201);
    }

    public function show(Tentative $tentative)
    {
        return response()->json($tentative->load('reponses.question', 'quiz'));
    }

    public function submitReponse(Request $request, Tentative $tentative)
    {
        $data = $request->validate([
            'id_question'      => 'required|exists:questions,id_question',
            'id_option_choisie' => 'required|exists:option_reponses,id_option',
        ]);

        $reponse = ReponseUtilisateur::create([
            'id_tentative'      => $tentative->id_tentative,
            'id_question'       => $data['id_question'],
            'id_option_choisie' => $data['id_option_choisie'],
        ]);

        return response()->json($reponse, 201);
    }

    public function terminer(Tentative $tentative)
    {
        // Calculer le score
        $reponses = $tentative->reponses()->with('question', 'optionChoisie')->get();
        $scoreTotal = 0;

        foreach ($reponses as $rep) {
            if ($rep->optionChoisie && $rep->optionChoisie->est_correct) {
                $scoreTotal += $rep->question->poids_pourcentage;
            }
        }

        $tentative->update([
            'date_fin'             => now(),
            'score_total'          => $scoreTotal,
            'temps_total_secondes' => now()->diffInSeconds($tentative->date_debut),
            'statut'               => $scoreTotal >= 60 ? 'REUSSI' : 'ECHOUE',
        ]);

        return response()->json($tentative);
    }

    public function index(Request $request)
    {
        $query = Tentative::with(['user', 'quiz']);
        if ($request->has('id_user')) {
            $query->where('id_user', $request->id_user);
        }
        return response()->json($query->paginate(15));
    }
}