<?php

namespace App\Http\Controllers;

use App\Models\AboutMe;
use Illuminate\Http\Request;

class AboutMeController extends Controller
{
    // 🔹 Récupérer le paragraphe unique
    public function index()
    {
        $about = AboutMe::first();
        return response()->json($about);
    }

    // 🔹 Créer ou mettre à jour le paragraphe
    public function updateOrCreate(Request $request)
    {
        $request->validate([
            'textme' => 'required|string',
        ]);

        // S'il y a déjà une entrée, on la met à jour. Sinon, on la crée.
        $about = AboutMe::first();

        if ($about) {
            $about->update(['textme' => $request->textme]);
        } else {
            $about = AboutMe::create(['textme' => $request->textme]);
        }

        return response()->json($about);
    }
}
