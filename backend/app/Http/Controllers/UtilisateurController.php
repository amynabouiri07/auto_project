<?php
// app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UtilisateurController  extends Controller
{
    public function index()
    {
        $users = User::paginate(15);
        return response()->json($users);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'          => 'required|string|max:255',
            'prenom'       => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'mot_de_passe' => 'required|string|min:8',
            'role'         => 'in:ADMIN,MANAGER,FORMATEUR,USER',
        ]);

        $data['mot_de_passe'] = Hash::make($data['mot_de_passe']);

        $user = User::create($data);
        return response()->json($user, 201);
    }

    public function show(User $user)
    {
        return response()->json($user);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'nom'    => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'email'  => 'sometimes|email|unique:users,email,' . $user->id_user . ',id_user',
            'role'   => 'sometimes|in:ADMIN,MANAGER,FORMATEUR,USER',
            'statut' => 'sometimes|in:ACTIF,BLOQUE,SUPPRIME',
        ]);

        $user->update($data);
        return response()->json($user);
    }

    public function destroy(User $user)
    {
        $user->update(['statut' => 'SUPPRIME']);
        return response()->json(['message' => 'Utilisateur supprimé (soft)']);
    }
}