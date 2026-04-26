<?php
// app/Http/Controllers/CertificatController.php

namespace App\Http\Controllers;

use App\Models\Certificat;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CertificatController extends Controller
{
    public function index(Request $request)
    {
        $query = Certificat::with(['user', 'specialite']);
        if ($request->has('id_user')) {
            $query->where('id_user', $request->id_user);
        }
        return response()->json($query->paginate(15));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_user'       => 'required|exists:users,id_user',
            'id_specialite' => 'required|exists:specialites,id_specialite',
            'niveau'        => 'required|integer|min:1',
            'score_moyen'   => 'required|numeric|between:0,100',
        ]);

        $data['reference'] = 'CERT-' . strtoupper(Str::random(8));

        $certificat = Certificat::create($data);
        return response()->json($certificat, 201);
    }

    public function show(Certificat $certificat)
    {
        return response()->json($certificat->load('user', 'specialite'));
    }

    public function updateStatut(Request $request, Certificat $certificat)
    {
        $data = $request->validate([
            'statut' => 'required|in:EN_ATTENTE,VALIDE,REFUSE',
        ]);

        $certificat->update($data);
        return response()->json($certificat);
    }
}