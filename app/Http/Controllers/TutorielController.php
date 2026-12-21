<?php

namespace App\Http\Controllers;

use App\Models\Tutoriel;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TutorielController extends Controller
{
    /* ===================== Partie publique ===================== */

    public function showDefault()
    {
        $tutoriels = $this->listePublique();
        $tutoriel = $tutoriels->first(); // null s'il n'y a aucune vidéo
        return view('tutoriels.show', compact('tutoriels', 'tutoriel'));
    }

    public function show(Tutoriel $tutoriel)
    {
        abort_unless($tutoriel->actif, 404);
        $tutoriels = $this->listePublique();
        return view('tutoriels.show', compact('tutoriels', 'tutoriel'));
    }

    private function listePublique()
    {
        return Tutoriel::where('actif', true)
            ->orderBy('categorie')->orderBy('ordre')->orderBy('id')->get();
    }

    /* ===================== Administration ===================== */

    public function index()
    {
        $tutoriels = Tutoriel::orderBy('categorie')->orderBy('ordre')->orderBy('id')->get();
        return view('tutoriels.index', compact('tutoriels'));
    }

    public function create()
    {
        return view('tutoriels.create', ['categories' => $this->categories()]);
    }

    public function store(Request $request)
    {
        Tutoriel::create($this->donnees($request));

        return redirect()->route('tutoriels.index')->with('status', 'Tutoriel ajouté avec succès.');
    }

    public function edit(Tutoriel $tutoriel)
    {
        return view('tutoriels.edit', [
            'tutoriel' => $tutoriel,
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, Tutoriel $tutoriel)
    {
        $tutoriel->update($this->donnees($request));

        return redirect()->route('tutoriels.index')->with('status', 'Tutoriel mis à jour avec succès.');
    }

    public function destroy(Tutoriel $tutoriel)
    {
        $tutoriel->delete();

        return redirect()->route('tutoriels.index')->with('status', 'Tutoriel supprimé.');
    }

    /* ===================== Outils internes ===================== */

    private function categories()
    {
        return Tutoriel::whereNotNull('categorie')->distinct()->orderBy('categorie')->pluck('categorie');
    }

    // Valide la saisie et la transforme en données prêtes à enregistrer
    private function donnees(Request $request): array
    {
        $data = $request->validate([
            'titre' => 'required|string|max:150',
            'categorie' => 'nullable|string|max:80',
            'description' => 'nullable|string|max:1000',
            'lien' => 'required|string|max:255',
            'ordre' => 'nullable|integer|min:0|max:9999',
        ], [
            'titre.required' => 'Le titre est obligatoire.',
            'lien.required' => 'Le lien YouTube est obligatoire.',
            'ordre.integer' => "L'ordre doit être un nombre entier.",
        ]);

        $id = Tutoriel::extraireId(trim($data['lien']));
        if (!$id) {
            throw ValidationException::withMessages([
                'lien' => "Ce lien n'est pas une adresse YouTube valide.",
            ]);
        }

        return [
            'titre' => $data['titre'],
            'categorie' => $data['categorie'] ?? null,
            'description' => $data['description'] ?? null,
            'youtube_id' => $id,
            'ordre' => $data['ordre'] ?? 0,
            'actif' => $request->boolean('actif'),
        ];
    }
}
