<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cv;
use Illuminate\Support\Facades\Storage;

class CvController extends Controller
{
    // 🔹 Récupérer le CV unique (pour l’afficher ou le télécharger)
    public function index()
    {
        $cv = Cv::first();
        return response()->json($cv);
    }

    // 🔹 Créer ou mettre à jour le CV unique
    public function updateOrCreate(Request $request)
    {
        $request->validate([
            'cv' => 'required|mimes:pdf|max:2048', // max 2MB, uniquement PDF
        ]);

        if ($request->hasFile('cv')) {
            $file = $request->file('cv');

            // Nom unique
            $filename = time() . '_' . $file->getClientOriginalName();
            $filepath = $file->storeAs('cvs', $filename, 'public');

            // Récupérer le CV existant s'il y en a un
            $cv = Cv::first();

            // Supprimer l’ancien fichier s’il existe
            if ($cv && Storage::disk('public')->exists($cv->filepath)) {
                Storage::disk('public')->delete($cv->filepath);
            }

            // Mettre à jour ou créer
            if ($cv) {
                $cv->update([
                    'file' => $file,
                    'filepath' => $filepath,
                ]);
            } else {
                $cv = Cv::create([
                    'file' => $file,
                    'filepath' => $filepath,
                ]);
            }

            return response()->json([
                'message' => 'CV importé ou mis à jour avec succès ✅',
                'data' => $cv
            ]);
        }

        return response()->json(['message' => 'Aucun fichier reçu'], 400);
    }

    // 🔹 Télécharger le CV
    public function download()
    {
        $cv = Cv::first();

        if (!$cv || !Storage::disk('public')->exists($cv->filepath)) {
            return response()->json(['message' => 'Aucun CV trouvé'], 404);
        }

        // 🔸 Assure-toi que le nom du fichier ne contient pas de /
        $safeFilename = str_replace(['/', '\\'], '_', $cv->file);

        return response()->download(storage_path('app/public/' . $cv->filepath), $safeFilename);
    }
}
