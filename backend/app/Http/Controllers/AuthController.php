<?php
// app/Http/Controllers/AuthController.php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // ========================
    // INSCRIPTION
    // ========================
    public function register(Request $request)
    {
        $data = $request->validate([
            'nom'          => 'required|string|max:255',
            'prenom'       => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'mot_de_passe' => 'required|string|min:8|confirmed',
            // mot_de_passe_confirmation doit être envoyé aussi
        ]);

        $user = User::create([
            'nom'          => $data['nom'],
            'prenom'       => $data['prenom'],
            'email'        => $data['email'],
            'mot_de_passe' => Hash::make($data['mot_de_passe']),
            'role'         => 'USER',   // par défaut
            'statut'       => 'ACTIF',
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Inscription réussie',
            'user'    => $user,
            'token'   => $token,
        ], 201);
    }

    // ========================
    // CONNEXION
    // ========================
    public function login(Request $request)
    {
        $request->validate([
            'email'        => 'required|email',
            'mot_de_passe' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        // Vérifier l'utilisateur et le mot de passe
        if (! $user || ! Hash::check($request->mot_de_passe, $user->mot_de_passe)) {
            throw ValidationException::withMessages([
                'email' => ['Les identifiants sont incorrects.'],
            ]);
        }

        // Vérifier si le compte est actif
        if ($user->statut !== 'ACTIF') {
            return response()->json([
                'message' => 'Votre compte est bloqué ou supprimé.',
            ], 403);
        }

        // Supprimer les anciens tokens (optionnel — un seul token actif)
        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'user'    => $user,
            'token'   => $token,
        ]);
    }

    // ========================
    // DÉCONNEXION
    // ========================
    public function logout(Request $request)
    {
        // Révoquer le token actuel
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Déconnexion réussie',
        ]);
    }

    // ========================
    // PROFIL UTILISATEUR
    // ========================
    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'user' => $user->load([
                'specialitesUtilisateur',
                'specialitesFormateur',
                'certificats',
            ]),
        ]);
    }

    // ========================
    // METTRE À JOUR LE PROFIL
    // ========================
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'nom'    => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'email'  => 'sometimes|email|unique:users,email,' . $user->id_user . ',id_user',
        ]);

        $user->update($data);

        return response()->json([
            'message' => 'Profil mis à jour',
            'user'    => $user,
        ]);
    }

    // ========================
    // CHANGER LE MOT DE PASSE
    // ========================
    public function changePassword(Request $request)
    {
        $request->validate([
            'ancien_mot_de_passe'  => 'required|string',
            'mot_de_passe'         => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (! Hash::check($request->ancien_mot_de_passe, $user->mot_de_passe)) {
            throw ValidationException::withMessages([
                'ancien_mot_de_passe' => ['L\'ancien mot de passe est incorrect.'],
            ]);
        }

        $user->update([
            'mot_de_passe' => Hash::make($request->mot_de_passe),
        ]);

        // Révoquer tous les tokens (forcer la reconnexion)
        $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Mot de passe changé avec succès',
            'token'   => $token,
        ]);
    }
}