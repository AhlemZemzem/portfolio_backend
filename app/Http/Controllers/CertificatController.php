<?php

namespace App\Http\Controllers;

use App\Models\Certificat;
use Illuminate\Http\Request;

class CertificatController extends Controller
{
    public function index()
    {
        $certificats = Certificat::all();
        return response()->json($certificats);
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre_certificat' => 'required|string|max:255',
            'photo_certificat' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif,svg|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo_certificat')) {
            $photoPath = $request->file('photo_certificat')->store('certificats', 'public');
        }

        $certificat = Certificat::create([
            'titre_certificat' => $request->titre_certificat,
            'photo_certificat' => $photoPath,
        ]);

        return response()->json($certificat, 201);
    }

    public function show($id)
    {
        $certificat = Certificat::findOrFail($id);
        return response()->json($certificat);
    }

    public function update(Request $request, $id)
    {
        $certificat = Certificat::findOrFail($id);

        $request->validate([
            'titre_certificat' => 'sometimes|required|string|max:255',
            'photo_certificat' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('photo_certificat')) {
            $photoPath = $request->file('photo_certificat')->store('certificats', 'public');
            $certificat->photo_certificat = $photoPath;
        }

        if ($request->titre_certificat) {
            $certificat->titre_certificat = $request->titre_certificat;
        }

        $certificat->save();

        return response()->json($certificat);
    }

    public function destroy($id)
    {
        $certificat = Certificat::findOrFail($id);
        $certificat->delete();

        return response()->json(['message' => 'Certificat supprimé avec succès']);
    }
}
