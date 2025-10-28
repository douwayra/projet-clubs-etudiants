<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use App\Models\Club;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvenementController extends Controller
{
    // 📄 Liste des événements (option : filtre par club ou date)
    public function index(Request $request)
    {
        $query = Evenement::with('club');

        if ($request->has('club_id')) {
            $query->where('club_id', $request->club_id);
        }

        if ($request->has('date')) {
            $query->whereDate('date', $request->date);
        }

        return response()->json($query->get());
    }

    // 👁️ Détail d’un événement
    public function show($id)
    {
        $event = Evenement::with('club')->findOrFail($id);
        return response()->json($event);
    }

    // ➕ Créer un événement (responsable seulement pour ses clubs)
    public function store(Request $request)
    {
        $request->validate([
            'titre'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'date'        => 'required|date',
            'lieu'        => 'required|string',
            'club_id'     => 'required|exists:clubs,id',
        ]);

        $club = Club::findOrFail($request->club_id);

        // Vérifier si l'utilisateur est bien le responsable du club
        if ($club->user_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $event = Evenement::create($request->all());

        return response()->json($event, 201);
    }

    // ✏️ Modifier un événement
    public function update(Request $request, $id)
    {
        $event = Evenement::findOrFail($id);

        if ($event->club->user_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $event->update($request->only(['titre', 'description', 'date', 'lieu']));

        return response()->json($event);
    }

    // ❌ Supprimer un événement
    public function destroy($id)
    {
        $event = Evenement::findOrFail($id);

        if ($event->club->user_id !== Auth::id()) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $event->delete();

        return response()->json(['message' => 'Événement supprimé.']);
    }
}
