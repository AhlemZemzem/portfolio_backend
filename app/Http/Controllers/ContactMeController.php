<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMe;

class ContactMeController extends Controller
{
    /**
     * Ajouter un message de contact
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        $contact = ContactMe::create($validated);

        return response()->json([
            'message' => 'Message envoyé avec succès',
            'data' => $contact
        ], 201);
    }

    /**
     * Afficher tous les messages
     */
    public function index()
    {
        return response()->json(ContactMe::all());
    }

    /**
     * Supprimer un message
     */
    public function destroy($id)
    {
        $contact = ContactMe::findOrFail($id);
        $contact->delete();

        return response()->json(['message' => 'Message supprimé avec succès']);
    }
}
