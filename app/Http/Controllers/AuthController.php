<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Connexion de l'administrateur
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Email ou mot de passe incorrect'], 401);
        }

        // Supprime les anciens tokens pour éviter la multiplication
        $user->tokens()->delete();

        // Crée un nouveau token
        $token = $user->createToken('admin_token')->plainTextToken;

        return response()->json([
            'message' => 'Connexion réussie',
            'admin' => $user,
            'token' => $token,
        ]);
    }

    /**
     * Déconnexion de l'administrateur
     */
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json(['message' => 'Déconnexion réussie']);
    }

    /**
     * Profil de l'administrateur connecté
     */
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }
}
