<?php

namespace App\Http\Controllers;

use App\Services\ScanPieceService;
use Illuminate\Http\Request;
use Throwable;

class ScanPieceController extends Controller
{
    public function create()
    {
        // Reprendre ici la même requête que pour le formulaire actuel
        $departements = \App\Models\Departement::orderBy('nom')->get();
        $projets      = \App\Models\Projet::latest()->get();

        return view('individuelles.create-scan', compact('departements', 'projets'));
    }

    public function lire(Request $request, ScanPieceService $scan)
    {
        $request->validate([
            'recto' => 'required|image|mimes:jpg,jpeg,png|max:5120|dimensions:max_width=4000,max_height=4000',
            'verso' => 'required|image|mimes:jpg,jpeg,png|max:5120|dimensions:max_width=4000,max_height=4000',
        ]);

        $jpeg = $scan->fusionner(
            $request->file('recto')->getRealPath(),
            $request->file('verso')->getRealPath()
        );
        $jeton = $scan->garderTemporairement($jpeg);

        try {
            $donnees = $scan->extraire($jpeg);
        } catch (Throwable $e) {
            report($e);
            // La pièce est conservée : la saisie manuelle reste possible
            $donnees = null;
        }

        /* return response()->json(['jeton' => $jeton, 'donnees' => $donnees]); */
        $photo = $scan->extrairePhoto($request->file('recto')->getRealPath(), $jeton);

        return response()->json(['jeton' => $jeton, 'donnees' => $donnees, 'photo' => $photo]);
    }
}
