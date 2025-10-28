<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\InscriptionClub;
use App\Models\InscriptionEvenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InscriptionController extends Controller
{
    // ✅ S'inscrire à un club
    public function inscrireClub(Request $request, $club_id)
    {
        $exist = InscriptionClub::where('user_id', Auth::id())
                                ->where('club_id', $club_id)
                                ->first();

        if ($exist) {
            return response()->json(['message' => 'Déjà inscrit à ce club'], 409);
        }

        $inscription = InscriptionClub::create([
            'user_id' => Auth::id(),
            'club_id' => $club_id,
            'date_inscription' => now(),
        ]);

        return response()->json($inscription, 201);
    }

    // ❌ Se désinscrire d’un club
    public function desinscrireClub($club_id)
    {
        $deleted = InscriptionClub::where('user_id', Auth::id())
                                  ->where('club_id', $club_id)
                                  ->delete();

        return response()->json(['message' => 'Désinscription réussie']);
    }

    // ✅ S'inscrire à un événement
    public function inscrireEvenement(Request $request, $evenement_id)
    {
        $exist = InscriptionEvenement::where('user_id', Auth::id())
                                     ->where('evenement_id', $evenement_id)
                                     ->first();

        if ($exist) {
            return response()->json(['message' => 'Déjà inscrit à cet événement'], 409);
        }

        $inscription = InscriptionEvenement::create([
            'user_id'       => Auth::id(),
            'evenement_id'  => $evenement_id,
        ]);

        return response()->json($inscription, 201);
    }

    // ❌ Se désinscrire d’un événement
    public function desinscrireEvenement($evenement_id)
    {
        InscriptionEvenement::where('user_id', Auth::id())
                            ->where('evenement_id', $evenement_id)
                            ->delete();

        return response()->json(['message' => 'Désinscription réussie']);
    }
}
