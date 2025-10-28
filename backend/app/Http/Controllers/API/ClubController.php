<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClubController extends Controller
{
    // 🔎 Lister tous les clubs (avec filtre domaine)
    public function index(Request $request)
    {
        $query = Club::query();

        if ($request->has('domaine')) {
            $query->where('domaine', $request->domaine);
        }

        return response()->json($query->with('responsable')->get());
    }

    public function stats($id)
{
    $club = \App\Models\Club::withCount('inscriptions')->findOrFail($id);

    $evenements = $club->evenements;

    $stats = [
        'membres' => $club->inscriptions_count,
        'evenements_passes' => $evenements->where('date', '<', now())->count(),
        'evenements_venir'  => $evenements->where('date', '>=', now())->count(),
    ];

    return response()->json($stats);
}


    // 📄 Voir un club
    public function show($id)
    {
        $club = Club::with(['responsable', 'evenements'])->findOrFail($id);
        return response()->json($club);
    }

    // ➕ Créer un club (responsable uniquement)
    public function store(Request $request)
    {
        $request->validate([
            'nom'        => 'required|string|max:255',
            'description'=> 'nullable|string',
            'domaine'    => 'required|string',
            'logo'       => 'nullable|string',
            'reseaux'    => 'nullable|string',
        ]);

        $club = Club::create([
            'nom'        => $request->nom,
            'description'=> $request->description,
            'domaine'    => $request->domaine,
            'logo'       => $request->logo,
            'reseaux'    => $request->reseaux,
            'user_id'    => Auth::id(),
        ]);

        return response()->json($club, 201);
    }

    // ✏️ Modifier un club
    public function update(Request $request, $id)
    {
        $club = Club::findOrFail($id);

        // Autoriser uniquement le responsable créateur
        if ($club->user_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $club->update($request->only(['nom', 'description', 'domaine', 'logo', 'reseaux']));

        return response()->json($club);
    }

    // ❌ Supprimer un club
    public function destroy($id)
    {
        $club = Club::findOrFail($id);

        if ($club->user_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $club->delete();

        return response()->json(['message' => 'Club supprimé']);
    }
}
