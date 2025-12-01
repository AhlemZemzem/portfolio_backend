<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Experience;

class ExperienceController extends Controller
{
    // Ajouter une expérience
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:Internship,Work',
            'titre' => 'required|string|max:255',
            'lieu' => 'required|string|max:255',
            'description' => 'required|string',
            'date_debut' => 'required|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        $experience = Experience::create($request->all());

        return response()->json([
            'message' => 'Expérience ajoutée ✅',
            'data' => $experience
        ]);
    }

    // Lister toutes les expériences
    public function index()
    {
        return response()->json(Experience::all());
    }

    // Mettre à jour une expérience
    public function update(Request $request, $id)
    {
        $experience = Experience::findOrFail($id);

        $request->validate([
            'type' => 'sometimes|in:Internship,Work',
            'titre' => 'sometimes|string|max:255',
            'lieu' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'date_debut' => 'sometimes|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        $experience->update($request->all());

        return response()->json([
            'message' => 'Expérience mise à jour ✅',
            'data' => $experience
        ]);
    }

    // Supprimer une expérience
    public function destroy($id)
    {
        $experience = Experience::findOrFail($id);
        $experience->delete();

        return response()->json([
            'message' => 'Expérience supprimée ✅'
        ]);
    }
}
