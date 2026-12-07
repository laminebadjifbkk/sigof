<?php

namespace App\Http\Controllers;

use App\Exports\ExportPrisenchargeStatut;
use App\Exports\PrisenchargeExport;
use App\Mail\ConfirmationInscriptionPchare;
use App\Models\Formulaire;
use App\Models\HistoriquePriseEnCharge;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Kris\LaravelFormBuilder\Form;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Str;
use ZipArchive;
use Illuminate\Validation\Rule;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class FormulaireController extends Controller
{
    /*  public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(['role:super-admin|Ingenieur|Demandeur|DIOF|ADIOF']);
        $this->middleware("permission:formulaire-view", ["only" => ["index"]]);
    } */
    // Affichage du formulaire
    public function create()
    {
        /* // Définir la période d'ouverture des inscriptions
        $debut = Carbon::create(2025, 11, 10, 8, 0, 0);   // 10 novembre 2025 à 08h00
        $fin   = Carbon::create(2025, 11, 12, 17, 0, 0);  // 12 novembre 2025 à 17h00

        $now = Carbon::now();

        // Vérifier si on est hors période
        if ($now->lt($debut) || $now->gt($fin)) {
            Alert::error('Désolé', 'Les inscriptions ne sont ouvertes que du 10 novembre à 08h00 au 12 novembre à 17h00.');
            return redirect()->back(); // ou une autre route sûre
        } */

        // Sinon afficher le formulaire
        return view('formulaire.create');
    }

    // Enregistrement du formulaire
    public function store(Request $request)
    {
        // --- Période d'ouverture des candidatures ---
       /*  $dateOuverture = Carbon::create(2026, 9, 28, 8, 0, 0, 'Africa/Dakar');
        $dateFermeture = Carbon::create(2026, 10, 3, 17, 0, 0, 'Africa/Dakar');
        $maintenant    = Carbon::now('Africa/Dakar');

        if ($maintenant->lt($dateOuverture)) {
            return redirect()->back()->with('error', 'Les candidatures ne sont pas encore ouvertes.');
        }

        if ($maintenant->gt($dateFermeture)) {
            return redirect()->back()->with('error', 'Les candidatures sont désormais fermées.');
        } */

        // --- Détection d'une inscription existante (CIN + e-mail obligatoirement identiques) ---
        $existant = null;
        $parCin   = Formulaire::where('cin', $request->input('cin'))->first();
        $parEmail = Formulaire::where('email', $request->input('email'))->first();

        if ($parCin || $parEmail) {
            if ($parCin && $parEmail && $parCin->id === $parEmail->id) {
                $existant = $parCin; // même CIN et même e-mail => mise à jour
            } else {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Une inscription existe déjà. Pour la mettre à jour, vous devez utiliser exactement le même CIN et la même adresse e-mail.');
            }
        }

        // --- Validation (unicité ignorée pour l'enregistrement existant) ---
        $validated = $request->validate([
            'cin'                  => ['required', 'string', 'max:14', Rule::unique('formulaires', 'cin')->ignore($existant?->id)],
            /* 'cin' => [
                'required',
                'string',
                'max:14',
                Rule::unique('formulaires', 'cin')
                    ->ignore($existant?->id)
                    ->whereNull('deleted_at'),
            ], */
            'civilite'             => 'required|string|max:5',
            'prenom'               => 'required|string',
            'nom'                  => 'required|string',
            'date_naissance'       => [
                'required',
                'date',
                'before_or_equal:today',
                function ($attribute, $value, $fail) {
                    $age = Carbon::parse($value)->age;
                    if ($age < 15 || $age > 45) {
                        $fail('La prise en charge est ouverte aux candidats âgés de 15 à 45 ans.');
                    }
                },
            ],
            'lieu_naissance'       => 'required|string',
            'email'                => ['required', 'email', Rule::unique('formulaires', 'email')->ignore($existant?->id)],
            /* 'email' => [
                'required',
                'email',
                Rule::unique('formulaires', 'email')
                    ->ignore($existant?->id)
                    ->whereNull('deleted_at'),
            ], */
            'telephone'            => 'required|string|size:9',
            'telephone_secondaire' => 'required|string|size:9',
            'adresse'              => 'required|string',
            'dernier_diplome'      => 'required|string',
            'nom_etablissement'    => 'required|string',
            'autre_2'              => 'nullable|string|max:20',
            'adresse_etablessement' => 'required|string|max:20',
            'telephone_etablissement' => 'required|string|size:9',
            'region'               => 'required|string',
            'formation'            => 'required|string',
            'diplome_vise'         => 'required|string',
            'montant_inscription'  => 'required|numeric|min:0',
            'montant_mensualite'   => 'required|numeric|min:0',
            'montant_unique'       => 'nullable|numeric|min:0',
            'duree'                => 'required|integer|min:1|max:3',
            'handicape'            => 'required|string',
            'type_handicap'        => 'nullable|string',
            'orphelin'             => 'required|string',
            'type_orphelin'        => 'nullable|string',
            'facture_file'         => 'required|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'cin_file'             => 'required|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'diplome'              => 'required|file|mimes:pdf,jpg,jpeg,png|max:1024',
            'cv'                   => 'required|file|mimes:pdf,jpg,jpeg,png|max:1024',
        ]);

        // champ => [préfixe du nom, dossier]
        $fichiers = [
            'facture_file' => ['Facture',  'factures'],
            'cin_file'     => ['CIN',      'cins'],
            'diplome'      => ['DIPLOME',  'diplomes'],
            'cv'           => ['CV',       'cvs'],
        ];

        //début bloc 1 ajout après ferméture
        // Utilisateur connecté
        $user = auth()->user();
        // Vérifier si l'utilisateur est admin ou super-admin
        $isAdmin = $user && $user->hasAnyRole(['super-admin', 'admin']);

        // --- Période d'ouverture des candidatures ---
        $dateOuverture = Carbon::create(2026, 9, 28, 8, 0, 0, 'Africa/Dakar');
        $dateFermeture = Carbon::create(2026, 10, 3, 17, 0, 0, 'Africa/Dakar');
        $maintenant    = Carbon::now('Africa/Dakar');

        // Les admins et super-admins peuvent enregistrer même après la fermeture
        if (!$isAdmin) {

            if ($maintenant->lt($dateOuverture)) {
                return redirect()->back()
                    ->with('error', 'Les candidatures ne sont pas encore ouvertes.');
            }

            if ($maintenant->gt($dateFermeture)) {
                return redirect()->back()
                    ->with('error', 'Les candidatures sont désormais fermées.');
            }
        }
        //fin du bloc 1

        $donnees          = Arr::except($validated, array_keys($fichiers));
        $donnees['montant_unique'] = $donnees['montant_unique'] ?? null;
        $donnees['annee_scolaire']  = '2026-2027';
        $donnees['statut']  = 'Nouvelle';

        //début bloc 2
        // Utilisateur ayant créé le formulaire
        if ($user) {
            $donnees['created_by'] = $user->id;
        }
        //fin bloc 2

        $nouveauxChemins  = [];
        $anciensChemins   = [];

        try {
            DB::beginTransaction();

            // Upload des nouveaux fichiers
            foreach ($fichiers as $champ => [$prefixe, $dossier]) {
                $nouveauxChemins[$champ] = $this->enregistrerFichier($request, $champ, $prefixe, $dossier);
            }

            if ($existant) {
                // On mémorise les anciens fichiers pour les supprimer après le succès
                foreach (array_keys($fichiers) as $champ) {
                    if ($existant->{$champ}) {
                        $anciensChemins[] = $existant->{$champ};
                    }
                }

                //début bloc 3
                 // On ne modifie PAS created_by lors d'une mise à jour
                $donnees['update_by'] = $user?->id;

                // Évite qu'un éventuel created_by envoyé ailleurs soit remplacé
                unset($donnees['created_by']);
                //fin bloc 3


                $existant->update($donnees + $nouveauxChemins);
                $formulaire = $existant;
            } else {
                $formulaire = Formulaire::create($donnees + $nouveauxChemins);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();

            // On nettoie les fichiers fraîchement uploadés
            Storage::disk('public')->delete(array_filter($nouveauxChemins));

            report($e);
            Alert::error('Erreur', 'Une erreur est survenue lors de l\'enregistrement. Veuillez réessayer.');
            return redirect()->back()->withInput();
        }

        // Suppression des anciens fichiers, uniquement après réussite de la mise à jour
        if (!empty($anciensChemins)) {
            Storage::disk('public')->delete($anciensChemins);
        }

        HistoriquePriseEnCharge::create([
            'formulaire_id' => $formulaire->id,
            'statut' => $formulaire->statut,
            'motif' => $request->motif ?? null,
            'user_id' => auth()->id(),
        ]);

        session()->put('formulaire_confirme', $formulaire->id);

        Alert::success(
            'Succès',
            $existant ? 'Votre inscription a été mise à jour avec succès.' : 'Inscription effectuée avec succès.'
        );
        $formulaire->refresh();
        return redirect()->route('formulaire.confirmation', $formulaire);
        /* return redirect()->route('formulaire.confirmation', [
    'formulaire' => $formulaire->id,
]); */
    }

    /**
     * Enregistre un fichier uploadé et retourne son chemin (ou null s'il n'y a pas de fichier).
     */
    private function enregistrerFichier(Request $request, string $champ, string $prefixe, string $dossier): ?string
    {
        if (!$request->hasFile($champ)) {
            return null;
        }

        $fichier = $request->file($champ);

        $nom = preg_replace('/[^A-Za-z0-9]/', '', pathinfo($fichier->getClientOriginalName(), PATHINFO_FILENAME));
        $nomFinal = $prefixe . '_' . time() . '_' . $nom . '.' . $fichier->getClientOriginalExtension();

        // storeAs crée le dossier automatiquement s'il n'existe pas
        return $fichier->storeAs($dossier, $nomFinal, 'public');
    }

    /*  public function merci()
    {
        return view('formulaire.merci');
    } */


    public function confirmation(Formulaire $formulaire)
    {
        /* abort_unless(session('formulaire_confirme') === $formulaire->id, 403); */

        $isAdmin = auth()->user()?->hasAnyRole(['super-admin', 'admin', 'DEC']);

        if (!$isAdmin) {
            abort_unless(
                (int) session('formulaire_confirme') === (int) $formulaire->getKey(),
                403
            );
        }

        return view('formulaire.confirmation', compact('formulaire'));
    }


    // Résumé des demandes par année scolaire
    public function index()
    {
        // Une seule requête SQL : effectif par année scolaire et par statut
        $lignes = Formulaire::select('annee_scolaire', 'statut', DB::raw('COUNT(*) as total'))
            ->groupBy('annee_scolaire', 'statut')
            ->get();

        $total            = $lignes->sum('total');
        $totalFormulaires = number_format($total, 0, ',', ' ');

        $annees = $lignes
            ->groupBy(fn($l) => $l->annee_scolaire ?? 'Non définie')
            ->map(fn($groupe) => [
                'total'   => $groupe->sum('total'),
                'statuts' => $groupe
                    ->groupBy(fn($l) => $l->statut ?? 'Non défini')
                    ->map(fn($g) => $g->sum('total'))
                    ->sortDesc(),
            ])
            ->sortKeysDesc();   // 2026-2027 avant 2025-2026

        // « Non définie » toujours en dernier
        if ($nonDefinie = $annees->pull('Non définie')) {
            $annees->put('Non définie', $nonDefinie);
        }

        return view('formulaire.index', compact('annees', 'totalFormulaires'));
    }


    // Contenu de l'ancienne vue index, limité à une année scolaire
    /* public function showAnnee($annee)
    {
        $valeur = ($annee === 'Non définie') ? null : $annee;

        // Seules les colonnes utiles à la vue sont chargées
        $formulaires = Formulaire::where('annee_scolaire', $valeur)
            ->get(['id', 'region', 'statut']);

        abort_if($formulaires->isEmpty(), 404);

        $totalFormulaires = number_format($formulaires->count(), 0, ',', ' ');

        // Regroupement par région
        $groupes = $formulaires->groupBy(fn($item) => $item->region ?? 'Aucune région');

        // Regroupement par statut + pourcentages
        $grouperStatut = $formulaires->groupBy(fn($item) => $item->statut ?? 'Non défini');

        $statutPourcentages = [];
        foreach ($grouperStatut as $statut => $items) {
            $statutPourcentages[$statut] = [
                'count'   => $items->count(),
                'percent' => round(($items->count() / max(1, $formulaires->count())) * 100, 2),
            ];
        }

        return view('formulaire.annee', compact(
            'annee',
            'formulaires',
            'totalFormulaires',
            'groupes',
            'grouperStatut',
            'statutPourcentages'
        ));
    } */

        public function showAnnee($annee)
{
    $valeur = ($annee === 'Non définie') ? null : $annee;

    // Une seule requête agrégée : region x statut -> nombre
    $lignes = Formulaire::query()
        ->when(
            $valeur === null,
            fn ($q) => $q->whereNull('annee_scolaire'),
            fn ($q) => $q->where('annee_scolaire', $valeur)
        )
        ->selectRaw('region, statut, COUNT(*) as total')
        ->groupBy('region', 'statut')
        ->toBase()          // pas d'hydratation en modèles Eloquent
        ->get();

    abort_if($lignes->isEmpty(), 404);

    $total = (int) $lignes->sum('total');
    $totalFormulaires = number_format($total, 0, ',', ' ');

    // Par région (même clés qu'avant : 'Aucune région')
    $groupes = $lignes
        ->groupBy(fn ($l) => $l->region ?? 'Aucune région')
        ->map(fn ($items) => (int) $items->sum('total'));

    // Par statut + pourcentages
    $statutPourcentages = $lignes
        ->groupBy(fn ($l) => $l->statut ?? 'Non défini')
        ->map(function ($items) use ($total) {
            $count = (int) $items->sum('total');
            return [
                'count'   => $count,
                'percent' => round(($count / max(1, $total)) * 100, 2),
            ];
        })
        ->all();

    return view('formulaire.annee', compact(
        'annee',
        'totalFormulaires',
        'groupes',
        'statutPourcentages'
    ));
}
    public function show($id)
    {
        // Récupérer l'inscription par ID
        $formulaire = Formulaire::findOrFail($id);

        // Vérifier les permissions (facultatif si tu utilises @can dans la vue)
        $this->authorize('formulaire-view');

        $labels = [
            'cin' => 'Numéro CIN',
            'civilite' => 'Civilité',
            'prenom' => 'Prénom',
            'nom' => 'Nom',
            'date_naissance' => 'Date naissance',
            'lieu_naissance' => 'Lieu naissance',
            'email' => 'Adresse e-mail',
            'telephone' => 'Téléphone',
            'telephone_secondaire' => 'Téléphone secondaire',
            'adresse' => 'Adresse',
            'dernier_diplome' => 'Dernier diplôme obtenu',
            'nom_etablissement' => 'Établissement',
            'autre_2' => 'Sigle',
            'region' => 'Région',
            'formation' => 'Formation sollicitée',
            'diplome_vise' => 'Diplôme visé',
            'montant_inscription' => 'Montant inscription',
            'montant_mensualite' => 'Montant mensualité',
            'montant_unique' => 'Montant unique',
            'duree' => 'Durée (en années)',
            'handicape' => 'Situation de handicap',
            'type_handicap' => 'Type de handicap',
            'orphelin' => 'Orphelin',
            'type_orphelin' => 'Type d’orphelin',
            'cin_file' => 'Copie CIN',
            'facture_file' => 'Facture',
            'cv' => 'CV',
            'diplome' => 'Diplôme',
            /* 'statut' => 'Statut', */
        ];

        $fileFields = ['cin_file', 'facture_file', 'cv', 'diplome'];

        // Retourner la vue show avec les données
        return view('formulaire.show', compact('formulaire', 'labels', 'fileFields'));
    }

    public function edit($id)
    {
        // Récupérer l'inscription par ID
        $formulaire = Formulaire::findOrFail($id);

        // Vérifier les permissions (facultatif si tu utilises @can dans la vue)
        $this->authorize('formulaire-edit');

        $labels = [
            'cin' => 'Numéro CIN',
            'civilite' => 'Civilité',
            'prenom' => 'Prénom',
            'nom' => 'Nom',
            'date_naissance' => 'Date naissance',
            'lieu_naissance' => 'Lieu naissance',
            'email' => 'Adresse e-mail',
            'telephone' => 'Téléphone',
            'telephone_secondaire' => 'Téléphone secondaire',
            'adresse' => 'Adresse',
            'dernier_diplome' => 'Dernier diplôme obtenu',
            /* 'nom_etablissement' => 'Établissement',
            'autre_2' => 'Sigle', */
            'region' => 'Région',
            'formation' => 'Formation sollicitée',
            'diplome_vise' => 'Diplôme visé',
            'montant_inscription' => 'Montant inscription',
            'montant_mensualite' => 'Montant mensualité',
            'montant_unique' => 'Montant unique',
            'duree' => 'Durée (en années)',
            'handicape' => 'Situation de handicap',
            'type_handicap' => 'Type de handicap',
            'orphelin' => 'Orphelin',
            'type_orphelin' => 'Type d’orphelin',
            'cin_file' => 'Copie CIN',
            'facture_file' => 'Facture',
            'cv' => 'CV',
            'diplome' => 'Diplôme',
            /* 'autre_1' => 'Type apprenant', */
            /* 'statut' => 'Statut', */
        ];

        $fileFields = ['cin_file', 'facture_file', 'cv', 'diplome'];

        // Retourner la vue show avec les données
        return view('formulaire.update', compact('formulaire', 'labels', 'fileFields'));
    }

    public function update(Request $request, $id)
    {
        $formulaire = Formulaire::findOrFail($id);

        $data = $request->validate([
            'cin' => 'required|string|max:20',
            'civilite' => 'required|string|max:10',
            'prenom' => 'required|string|max:100',
            'nom' => 'required|string|max:100',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:100',
            'email' => 'nullable|email|max:255',
            'telephone' => 'required|string|max:20',
            'telephone_secondaire' => 'nullable|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'dernier_diplome' => 'nullable|string|max:255',
            'nom_etablissement' => 'nullable|string|max:255',
            'region' => 'required|string|max:100',
            'formation' => 'required|string|max:255',
            'diplome_vise' => 'nullable|string|max:255',
            'montant_inscription' => 'nullable|numeric',
            'montant_mensualite' => 'nullable|numeric',
            'montant_unique' => 'nullable|numeric',
            'duree' => 'nullable|string|max:50',
            'handicape' => 'nullable|string|max:10',
            'type_handicap' => 'nullable|string|max:255',
            'orphelin' => 'nullable|string|max:10',
            'type_orphelin' => 'nullable|string|max:255',
            /* 'statut' => 'required|string|max:50',  */
            'responsable_etablieement' => 'nullable|string|max:255',
            'adresse_etablessement' => 'nullable|string|max:255',
            'telephone_etablissement' => 'nullable|string|max:30',
            'annee_scolaire' => 'required',
            'regex:/^\d{4}-\d{4}$/',
            'montant_onfp' => 'nullable|numeric',
            'statut_certificat' => 'nullable|string|max:50',
            'autre_1' => 'nullable|string|max:100',
            'autre_2' => 'nullable|string|max:20',

            // fichiers
            'cin_file' => 'nullable|file|mimes:pdf,jpg,png|max:1024',
            'facture_file' => 'nullable|file|mimes:pdf,jpg,png|max:1024',
            'cv' => 'nullable|file|mimes:pdf,jpg,png|max:1024',
            'diplome' => 'nullable|file|mimes:pdf,jpg,png|max:1024',
            'certificat_file' => 'nullable|file|mimes:pdf,jpg,png|max:1024',
        ]);


        // Gestion des fichiers uploadés
        $fileDirectories = [
            'cin_file'      => 'uploads/cins',
            'facture_file'  => 'uploads/factures',
            'cv'            => 'uploads/cvs',
            'diplome'       => 'uploads/diplomes',
            'certificat_file'       => 'uploads/certificats',
        ];

        foreach ($fileDirectories as $fileField => $directory) {
            if ($request->hasFile($fileField)) {
                // Supprimer l'ancien fichier s'il existe
                if (!empty($formulaire->$fileField) && Storage::disk('public')->exists($formulaire->$fileField)) {
                    Storage::disk('public')->delete($formulaire->$fileField);
                }

                // Sauvegarder le nouveau fichier dans son dossier spécifique
                $path = $request->file($fileField)->store($directory, 'public');
                $data[$fileField] = $path;
            }
        }

        $formulaire->update($data);

          /* HistoriquePriseEnCharge::create([
            'formulaire_id' => $formulaire->id,
            'statut' => $formulaire->statut,
            'motif' => $formulaire->statut,
            'user_id' => auth()->id(),
        ]); */

        /* Alert::success('Succès', 'Les informations ont été mises à jour avec succès.'); */

        return redirect()
            ->route('formulaires.edit', $formulaire->id)
            ->with('status', 'Les informations ont été mises à jour avec succès.');
    }


    public function destroy($id)
    {
        $formulaire = Formulaire::findOrFail($id);
        // Vérifier les permissions (facultatif si tu utilises @can dans la vue)
        $this->authorize('formulaire-delete');

        // Supprimer les fichiers associés si ils existent
        foreach (['cin_file', 'facture_file', 'cv', 'diplome'] as $fileField) {
            if (!empty($formulaire->$fileField) && Storage::disk('public')->exists($formulaire->$fileField)) {
                Storage::disk('public')->delete($formulaire->$fileField);
            }
        }

        // Supprimer l'enregistrement
        $formulaire->delete();

        Alert::success('Succès', 'L’inscription a été supprimée avec succès.');

        return redirect()->route('formulaires.index');
    }


    public function generateReport(Request $request)
    {
        $this->validate($request, [
            'dossier'       => 'nullable|string',
            'cin'       => 'nullable|string',
            'nom'      => 'nullable|string',
            'prenom' => 'nullable|string',
            'telephone' => 'nullable|string',
            'email'     => 'nullable|email',
            'lieu_naissance'     => 'nullable|string',
        ]);

        if ($request?->cin == null &&
        $request->prenom == null &&
        $request->telephone == null &&
        $request->nom == null &&
        $request->email == null &&
        $request->dossier == null &&
        $request->lieu_naissance == null) {
            Alert::warning('Attention', 'Veuillez renseigner au moins un champ pour effectuer une recherche.');
            return redirect()->back();
        }

        $formulaires = Formulaire::where('prenom', 'LIKE', "%{$request?->prenom}%")
            ->where('nom', 'LIKE', "%{$request?->nom}%")
            ->where('id', 'LIKE', "%{$request?->dossier}%")
            ->where('cin', 'LIKE', "%{$request?->cin}%")
            ->where('telephone', 'LIKE', "%{$request?->telephone}%")
            ->where('email', 'LIKE', "%{$request?->email}%")
            ->where('lieu_naissance', 'LIKE', "%{$request?->lieu_naissance}%")
            ->distinct()
            ->get();

        $totalFormulaires = number_format($formulaires?->count(), 0, ',', ' ');

        // Regrouper par statut (y compris les null)
        $groupes = $formulaires->groupBy(function ($item) {
            return $item->region ?? 'Aucune région';
        });

        $labels = [
            'id' => 'Dossier',
            'cin' => 'CIN',
            'civilite' => 'Civilité',
            'prenom' => 'Prénom',
            'nom' => 'Nom',
            'date_naissance' => 'Date naissance',
            'lieu_naissance' => 'Lieu naissance',
            /* 'email' => 'Adresse e-mail', */
            'telephone' => 'Téléphone',
            /* 'telephone_secondaire' => 'Téléphone secondaire',
            'adresse' => 'Adresse',
            'dernier_diplome' => 'Dernier diplôme obtenu',
            'nom_etablissement' => 'Établissement', */
            'region' => 'Région',
            'formation' => 'Formation sollicitée',
            /* 'diplome_vise' => 'Diplôme visé',
            'montant_inscription' => 'Montant inscription',
            'montant_mensualite' => 'Montant mensualité',
            'montant_unique' => 'Montant unique', */
            /* 'duree' => 'Durée (en années)',
            'handicape' => 'Situation de handicap',
            'type_handicap' => 'Type de handicap', */
            /* 'orphelin' => 'Orphelin',
            'type_orphelin' => 'Type d’orphelin', */
            /* 'cin_file' => 'Copie CIN',
            'facture_file' => 'Facture',
            'cv' => 'CV',
            'diplome' => 'Diplôme' */
        ];

        /* return view('formulaire.index', compact(
            'formulaires',
            'totalFormulaires',
            'groupes',
            'labels'
        )); */
        return view('formulaire.resultats', compact(
            'formulaires',
            'totalFormulaires',
            'groupes',
            'labels'
        ));
    }

    public function exporterPrisenchargeExcel($statut, $region)
    {
        $fileName = "Prises en charge - {$region} - {$statut}.xlsx";

        return Excel::download(new PrisenchargeExport($statut, $region), $fileName);
    }

public function PrisenchargeExcel($statut, $annee_scolaire)
{
    // "2025/2026" ne peut pas servir dans un nom de fichier
    $anneeSafe  = $this->sanitizeFileName($annee_scolaire);
    $statutSafe = $this->sanitizeFileName($statut);

    // === 1. Dossier temporaire unique ===
    $tempPath = storage_path('app/temp/prisencharge_' . uniqid());
    File::ensureDirectoryExists($tempPath);

    // === 2. Générer l'Excel ===
    $fileName     = "Prises en charge - {$statutSafe} - {$anneeSafe}.xlsx";
    $relativeXlsx = "temp/{$fileName}";

    Excel::store(new ExportPrisenchargeStatut($statut, $annee_scolaire), $relativeXlsx, 'local');

    $excelPath = Storage::disk('local')->path($relativeXlsx);
    if (file_exists($excelPath)) {
        copy($excelPath, $tempPath . '/' . $fileName);
        @unlink($excelPath); // on ne garde pas le doublon
    } else {
        \Log::error("Excel non trouvé : " . $excelPath);
    }

    // === 3. Copier les pièces jointes par lots ===
    $attachments = [
        'cin_file'        => 'CIN',
        'facture_file'    => 'Facture',
        'cv'              => 'CV',
        'diplome'         => 'Diplome',
        'certificat_file' => 'Certificat',
    ];

    Formulaire::query()
        ->when($statut !== 'all', fn ($q) => $q->where('statut', $statut))
        ->where('annee_scolaire', $annee_scolaire)
        ->chunkById(25, function ($prises) use ($tempPath, $attachments) {
            foreach ($prises as $prise) {
                $dossierFolder = $tempPath . '/' . $this->sanitizeFileName(
                    ($prise->prenom ?? '') . '_' . ($prise->nom ?? '') . '_' . $prise->id
                );
                File::ensureDirectoryExists($dossierFolder);

                foreach ($attachments as $field => $prefix) {
                    $file = $prise->$field;
                    if (! $file || ! is_string($file)) {
                        continue;
                    }

                    $sourcePath = storage_path('app/public/' . $file);
                    if (! file_exists($sourcePath)) {
                        continue;
                    }

                    $filename = $this->sanitizeFileName($prefix . '_' . $prise->id)
                        . '.' . pathinfo($sourcePath, PATHINFO_EXTENSION);

                    @copy($sourcePath, $dossierFolder . '/' . $filename);
                }
            }
        });

    // === 4. Créer le ZIP ===
    $zipPath = storage_path("app/temp/Prises_en_charge_{$statutSafe}_{$anneeSafe}_" . uniqid() . ".zip");
    $zip = new \ZipArchive;

    if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($tempPath, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $file) {
            $filePath     = $file->getRealPath();
            $relativePath = substr($filePath, strlen(realpath($tempPath)) + 1);
            $zip->addFile($filePath, $relativePath);
        }
        $zip->close();
    }

    // === 5. Nettoyer le dossier temporaire puis télécharger ===
    File::deleteDirectory($tempPath);

    return response()
        ->download($zipPath, "Prises_en_charge_{$statutSafe}_{$anneeSafe}.zip")
        ->deleteFileAfterSend(true);
}

    protected function sanitizeFileName(string $name, int $maxLength = 150): string
    {
        // Remplacer les espaces et ponctuation par des tirets
        $clean = Str::slug($name, '-');

        // Fallback si le slug est vide (par ex. seulement des caractères non-latin)
        if ($clean === '' || $clean === null) {
            $clean = 'fichier';
        }

        // Limiter la longueur pour éviter les soucis OS/ZIP
        if (Str::length($clean) > $maxLength) {
            $clean = Str::limit($clean, $maxLength, '');
        }

        // Retirer éventuels tirets en double
        $clean = preg_replace('/-+/', '-', $clean);

        return $clean;
    }

    public function filtrerPrisenchargeParStatut($statut, $region)
    {

        /* $formulaires = Formulaire::where('statut', $statut)->where('region', $region)->get(); */

        $formulaires = collect();

        Formulaire::where('statut', $statut)
            ->where('region', $region)
            ->orderBy('id', 'desc')
            ->chunk(300, function ($batch) use (&$formulaires) {
                $formulaires = $formulaires->merge($batch);
            });

        $formulair      = $formulaires->count();
        $totalFormulaires = number_format($formulair, 0, ',', ' ');

        /*  // Regrouper par statut (y compris les null)
        $groupes = $formulaires->groupBy(function ($item) {
            return $item->statut ?? 'Aucun statut';
        }); */

        $labels = [
            'cin' => 'CIN',
            'civilite' => 'Civilité',
            'prenom' => 'Prénom',
            'nom' => 'Nom',
            'date_naissance' => 'Date naissance',
            'lieu_naissance' => 'Lieu naissance',
            /* 'email' => 'Adresse e-mail', */
            'telephone' => 'Téléphone',
            /* 'telephone_secondaire' => 'Téléphone secondaire',
            'adresse' => 'Adresse',
            'dernier_diplome' => 'Dernier diplôme obtenu',
            'nom_etablissement' => 'Établissement', */
            'region' => 'Région',
            'formation' => 'Formation sollicitée',
            /* 'diplome_vise' => 'Diplôme visé',
            'montant_inscription' => 'Montant inscription',
            'montant_mensualite' => 'Montant mensualité',
            'montant_unique' => 'Montant unique', */
            /* 'duree' => 'Durée (en années)',
            'handicape' => 'Situation de handicap',
            'type_handicap' => 'Type de handicap', */
            /* 'orphelin' => 'Orphelin',
            'type_orphelin' => 'Type d’orphelin', */
            /* 'cin_file' => 'Copie CIN',
            'facture_file' => 'Facture',
            'cv' => 'CV',
            'diplome' => 'Diplôme' */
        ];

        return view('formulaire.prisencharge-par-statut', compact('formulaires', 'statut', 'totalFormulaires', 'labels', 'region'));
    }

    public function filtrerPrisenchargeParStatutDiplome($statut, $region, $annee, $diplome)
{
    // Libellés d'affichage => NULL en base
    $statutValue  = in_array($statut, ['Non défini', 'Aucun statut', 'Aucun']) ? null : $statut;
    $regionValue  = ($region === 'Aucune région') ? null : $region;
    $diplomeValue = ($diplome === 'Aucun diplôme visé') ? null : $diplome;
    $anneeValue   = ($annee === 'Non définie') ? null : $annee;

    $formulaires = Formulaire::where('statut', $statutValue)
        ->where('region', $regionValue)
        ->where('diplome_vise', $diplomeValue)
        ->where('annee_scolaire', $anneeValue)
        ->orderBy('id', 'desc')
        ->get();

    $totalFormulaires = number_format($formulaires->count(), 0, ',', ' ');

    $labels = [
        'prenom' => 'Prénom',
        'nom' => 'Nom',
        'date_naissance' => 'Date naissance',
        'lieu_naissance' => 'Lieu naissance',
        'formation' => 'Formation sollicitée',
    ];

    return view('formulaire.prisencharge-par-statut-diplome', compact(
        'formulaires',
        'statut',
        'totalFormulaires',
        'labels',
        'region',
        'annee',
        'diplome'
    ));
}

    public function showregion($region, $annee)
    {
        // Vérifier les permissions
        $this->authorize('formulaire-view');

        // "Aucune région" / "Non définie" => NULL en base
        $regionValue = ($region === 'Aucune région') ? null : $region;
        $anneeValue  = ($annee === 'Non définie') ? null : $annee;

        // Seules les colonnes utilisées par la vue sont chargées
        $formulaires = Formulaire::where('region', $regionValue)
            ->where('annee_scolaire', $anneeValue)
            ->orderBy('id', 'desc')
            ->get(['id', 'statut', 'diplome_vise']);

        abort_if($formulaires->isEmpty(), 404);

        $formulaireCount  = number_format($formulaires->count(), 0, ',', ' ');
        $totalFormulaires = $formulaireCount;

        // Regrouper par diplôme visé (y compris les null)
        $groupes = $formulaires->groupBy(function ($item) {
            return $item->diplome_vise ?? 'Aucun diplôme visé';
        });

        // Regrouper par statut (y compris les null)
        $grouperegions = $formulaires->groupBy(function ($item) {
            return $item->statut ?? 'Non défini';
        });

        // Retourner la vue avec les résultats
        return view('formulaire.showregion', compact(
            'region',
            'annee',
            'totalFormulaires',
            'formulaireCount',
            'groupes',
            'grouperegions'
        ));
    }

    public function showregiondiplome($region, $annee, $diplome_vise)
{
    // Vérifier les permissions
    $this->authorize('formulaire-view');

    // "Aucune région" / "Aucun diplôme visé" / "Non définie" => NULL en base
    $regionValue  = ($region === 'Aucune région') ? null : $region;
    $diplomeValue = ($diplome_vise === 'Aucun diplôme visé') ? null : $diplome_vise;
    $anneeValue   = ($annee === 'Non définie') ? null : $annee;

    $formulaires = Formulaire::select('id', 'cin', 'prenom', 'nom', 'region', 'date_naissance', 'lieu_naissance', 'formation', 'statut')
        ->where('region', $regionValue)
        ->where('diplome_vise', $diplomeValue)
        ->where('annee_scolaire', $anneeValue)
        ->get();

    $formulaireCount  = number_format($formulaires->count(), 0, ',', ' ');
    $totalFormulaires = $formulaireCount;

    $labels = [
        /* 'cin' => 'CIN',
        'civilite' => 'Civilité', */
        'prenom' => 'Prénom',
        'nom' => 'Nom',
        'date_naissance' => 'Date nais.',
        'lieu_naissance' => 'Lieu naissance',
        'formation' => 'Formation sollicitée',
    ];

    // Regrouper par statut (y compris les null)
    $groupes = $formulaires->groupBy(function ($item) {
        return $item->statut ?? 'Aucun statut';
    });

    return view('formulaire.showregiondiplome', compact(
        'formulaires',
        'region',
        'annee',
        'labels',
        'totalFormulaires',
        'groupes',
        'formulaireCount',
        'diplome_vise'
    ));
}

    public function validationPriseEnCharge(Request $request, $id)
    {
        $formulaire = Formulaire::findOrFail($id);

        $data = $request->validate([
            'statut' => 'required|string|max:50',
            'motif'  => 'required_unless:statut,Nouvelle,Conforme,liste attente,Sélectionné,Validée,Admis(e)|string|max:500',
        ]);

        $formulaire->update($data);

        HistoriquePriseEnCharge::create([
            'formulaire_id' => $formulaire->id,
            'statut' => $formulaire->statut,
            'motif' => $request->motif ?? null,
            'user_id' => auth()->id(),
        ]);


        return redirect()
            ->back()
            ->with('status', 'Le statut de la prise en charge a été mis à jour avec succès.');
    }


    public function validationsHistotiquepc(Request $request)
    {
        $formulaire = Formulaire::with(['historiques' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }])->findOrFail($request->input('id'));

        return view("formulaire.historiquepc", compact('formulaire'));
    }

    /* public function showByStatut(Request $request, $statut, $annee_scolaire)
{

    $statutValue = ($statut === 'Non défini') ? null : $statut;
    $anneeValue  = ($annee_scolaire === 'Non définie') ? null : $annee_scolaire;

    $labels = [
        'prenom'         => 'Prénom',
        'nom'            => 'Nom',
        'date_naissance' => 'Date nais.',
        'lieu_naissance' => 'Lieu nais.',
        'telephone'      => 'Téléphone',
        'region'         => 'Région',
        'autre_2'        => 'Etablissement',
    ];

    $formulaires = Formulaire::query()
        ->when($statutValue === null,
            fn ($q) => $q->whereNull('statut'),
            fn ($q) => $q->where('statut', $statutValue))
        ->when($anneeValue === null,
            fn ($q) => $q->whereNull('annee_scolaire'),
            fn ($q) => $q->where('annee_scolaire', $anneeValue))
        ->select(array_merge(['id', 'statut'], array_keys($labels)))
        ->orderBy('id', 'desc')
        ->paginate(50)
        ->withQueryString();

    $total = $formulaires->total();
    $totalFormulaires = number_format($total, 0, ',', ' ');

    return view('formulaire.showstatut', compact(
        'formulaires', 'statut', 'annee_scolaire', 'total', 'totalFormulaires', 'labels'
    ));
} */

    public function showByStatut(Request $request, $statut, $annee_scolaire)
{
    $statutValue    = ($statut === 'Non défini') ? null : $statut;
    //$annee_scolaire = config('app.annee_scolaire'); // "2026-2027"

    $labels = [
        'prenom'         => 'Prénom',
        'nom'            => 'Nom',
        'date_naissance' => 'Date nais.',
        'lieu_naissance' => 'Lieu nais.',
        'telephone'      => 'Téléphone',
        'region'         => 'Région',
        'autre_2'        => 'Etablissement',
    ];

    $formulaires = Formulaire::query()
    ->when($statutValue === null,
        fn ($q) => $q->whereNull('statut'),
        fn ($q) => $q->where('statut', $statutValue))
    ->where('annee_scolaire', $annee_scolaire)
    ->select(array_merge(['id', 'statut', 'certificat_file', 'statut_certificat'], array_keys($labels)))
    ->orderBy('id', 'desc')
    ->paginate(500)
    ->withQueryString();

    $total            = $formulaires->total();
    $totalFormulaires = number_format($total, 0, ',', ' ');

    return view('formulaire.showstatut', compact(
        'formulaires', 'statut', 'annee_scolaire', 'total', 'totalFormulaires', 'labels'
    ));
}
    public function exportercontratlettrePDF(Request $request, $statut)
    {
        try {
            /* if ($statut, ['Sélectionné', 'liste attente']) {
                Alert::error('Attention', 'Impossible de télécharger les lettres : statut invalide.');
                return redirect()->back();
            } */

            // Récupération
            $formulaires = Formulaire::where('statut', $statut)->get();

            $dompdf  = new Dompdf();
            $options = $dompdf->getOptions();
            $dompdf->setOptions($options);

            $dompdf->loadHtml(view(
                'formulaire.contrats-lettres-pdf',
                compact(
                    'formulaires',
                    'statut'
                )
            ));


            // (Optional) Setup the paper size and orientation (portrait ou landscape)
            $dompdf->setPaper('Letter', 'portrait');

            // Render the HTML as PDF
            $dompdf->render();

            /* $name = 'Lettres agrément opérateurs, ' . $commissionagrement->commission . '.pdf'; */
            $name = 'Lettres_agrement_operateurs_' . $statut . '.pdf';

            // Optionnel : remplacer les caractères accentués
            $name = str_replace(
                [' ', 'é', 'è', 'ê', 'à', 'ç', ','],
                ['_', 'e', 'e', 'e', 'a', 'c', ''],
                $name
            );

            // Pour forcer le téléchargement
            /* $dompdf->stream($name, ['Attachment' => true]); */

            // Output the generated PDF to Browser
            $dompdf->stream($name, ['Attachment' => false]);
        } catch (\Exception $e) {
            Alert::error('Erreur', 'Une erreur est survenue lors de la génération du PDF.');
            return redirect()->back();
        }
    }

    public function exporterlalettrePDF($id)
    {
        try {
            /* // Récupérer le formulaire par ID
            $formulaire = Formulaire::findOrFail($id);

            // Logique pour déterminer le titre du responsable
            $responsable = $formulaire->responsable_etablieement;
            if (Str::contains($responsable, 'Monsieur le Directeur général')) {
                $titre = 'Le Directeur général';
            } elseif (Str::contains($responsable, 'Madame la Directrice générale')) {
                $titre = 'La Directrice générale';
            } elseif (Str::contains($responsable, 'Monsieur le Directeur')) {
                $titre = 'Le Directeur';
            } elseif (Str::contains($responsable, 'Madame la Directrice')) {
                $titre = 'La Directrice';
            } elseif (Str::contains($responsable, 'Monsieur le Doyen')) {
                $titre = 'Le Doyen';
            } elseif (Str::contains($responsable, 'Madame la Doyenne')) {
                $titre = 'La Doyenne';
            } elseif (Str::contains($responsable, 'Monsieur le Proviseur')) {
                $titre = 'Le Proviseur';
            } elseif (Str::contains($responsable, 'Madame la Proviseur')) {
                $titre = 'La Proviseur';
            } else {
                $titre = 'Le Responsable';
            } */

            // Récupérer le formulaire par ID
            $formulaire = Formulaire::findOrFail($id);

            // Logique pour déterminer le titre du responsable
            $responsable = Str::lower($formulaire->responsable_etablissement ?? '');

            if (Str::contains($responsable, 'monsieur le directeur général')) {
                $titre = 'Le Directeur général';
            } elseif (Str::contains($responsable, 'madame la directrice générale')) {
                $titre = 'La Directrice générale';
            } elseif (Str::contains($responsable, 'monsieur le directeur')) {
                $titre = 'Le Directeur';
            } elseif (Str::contains($responsable, 'madame la directrice')) {
                $titre = 'La Directrice';
            } elseif (Str::contains($responsable, 'monsieur le doyen')) {
                $titre = 'Le Doyen';
            } elseif (Str::contains($responsable, 'madame la doyenne')) {
                $titre = 'La Doyenne';
            } elseif (Str::contains($responsable, 'monsieur le proviseur')) {
                $titre = 'Le Proviseur';
            } elseif (Str::contains($responsable, 'madame la proviseur')) { // couvre aussi « proviseure »
                $titre = 'La Proviseure';
            } else {
                $titre = 'Le Responsable';
            }

            // Vérifier le statut
            /* if ($formulaire->statut, ['Sélectionné', 'liste attente']) {
                Alert::error('Attention', 'Impossible de télécharger : statut invalide.');
                return redirect()->back();
            } */

            // Préparer les données pour la vue PDF
            $options = new Options();
            $options->set('isPhpEnabled', true);              // ⭐ OBLIGATOIRE
            $options->set('isHtml5ParserEnabled', true);
            $dompdf = new Dompdf($options);

            $dompdf->loadHtml(view(
                'formulaire.lettre-pdf',
                compact('formulaire', 'titre')
            ));

            // Format du PDF
            $dompdf->setPaper('Letter', 'portrait');
            $dompdf->render();

            // Nom du fichier
            $name = 'Lettre_' . $formulaire->prenom . '_' . $formulaire->nom . '.pdf';
            $name = str_replace(
                [' ', 'é', 'è', 'ê', 'à', 'ç', ','],
                ['_', 'e', 'e', 'e', 'a', 'c', ''],
                $name
            );

            // Mettre à jour le modèle
            $formulaire->update([
                'statut_certificat' => 'Imprimé',
                'updated_by' => Auth::user()->id,
            ]);

            // Stream vers le navigateur
            return $dompdf->stream($name, ['Attachment' => true]);
        } catch (\Exception $e) {
            Alert::error('Erreur', 'Une erreur est survenue lors de la génération du PDF.');
            return redirect()->back();
        }
    }

    public function exporterlecontratPDF($id)
    {
        try {
            // Récupérer le formulaire par ID
            $formulaire = Formulaire::findOrFail($id);

            $nomEtablissement = $formulaire?->nom_etablissement ?? '';
            $nomEtablissement = $formulaire?->nom_etablissement ?? '';
            // Supprimer l', à , au uniquement en début de chaîne
            $nomEtablissement = preg_replace("/^(l'|à |au )/i", '', $nomEtablissement);

            $autre2 = $formulaire?->autre_2 ?? '';
            $autre2 = str_replace(["l'", 'à ', 'au '], '', $autre2);

            /* // Logique pour déterminer le titre du responsable
            $responsable = $formulaire->responsable_etablieement;
            if (Str::contains($responsable, 'Monsieur la Directeur général')) {
                $titre = 'Le Directeur général';
            } elseif (Str::contains($responsable, 'Madame la Directrice générale')) {
                $titre = 'La Directrice générale';
            } elseif (Str::contains($responsable, 'Monsieur le Directeur')) {
                $titre = 'Le Directeur';
            } elseif (Str::contains($responsable, 'Madame la Directrice')) {
                $titre = 'La Directrice';
            } elseif (Str::contains($responsable, 'Monsieur le Doyen')) {
                $titre = 'Le Doyen';
            } elseif (Str::contains($responsable, 'Madame la Doyenne')) {
                $titre = 'La Doyenne';
            } elseif (Str::contains($responsable, 'Monsieur la Proviseur')) {
                $titre = 'Le Proviseur';
            } elseif (Str::contains($responsable, 'Madame la Proviseur')) {
                $titre = 'La Proviseur';
            } else {
                $titre = 'Le Responsable';
            } */

            // Logique pour déterminer le titre du responsable
            $responsable = Str::lower($formulaire->responsable_etablissement ?? '');

            if (Str::contains($responsable, 'monsieur le directeur général')) {
                $titre = 'Le Directeur général';
            } elseif (Str::contains($responsable, 'madame la directrice générale')) {
                $titre = 'La Directrice générale';
            } elseif (Str::contains($responsable, 'monsieur le directeur')) {
                $titre = 'Le Directeur';
            } elseif (Str::contains($responsable, 'madame la directrice')) {
                $titre = 'La Directrice';
            } elseif (Str::contains($responsable, 'monsieur le doyen')) {
                $titre = 'Le Doyen';
            } elseif (Str::contains($responsable, 'madame la doyenne')) {
                $titre = 'La Doyenne';
            } elseif (Str::contains($responsable, 'monsieur le proviseur')) {
                $titre = 'Le Proviseur';
            } elseif (Str::contains($responsable, 'madame la proviseur')) { // couvre aussi « proviseure »
                $titre = 'La Proviseure';
            } else {
                $titre = 'Le Responsable';
            }

            // Vérifier le statut
            /*  if ($formulaire->statut, ['Sélectionné', 'liste attente']) {
                Alert::error('Attention', 'Impossible de télécharger : statut invalide.');
                return redirect()->back();
            } */

            // Préparer les données pour la vue PDF
            $options = new Options();
            $options->set('isPhpEnabled', true);              // ⭐ OBLIGATOIRE
            $options->set('isHtml5ParserEnabled', true);
            $dompdf = new Dompdf($options);

            $dompdf->loadHtml(view(
                'formulaire.contrat-pdf',
                compact('formulaire', 'titre', 'nomEtablissement', 'autre2')
            ));

            // Format du PDF
            $dompdf->setPaper('Letter', 'portrait');
            $dompdf->render();

            // Nom du fichier
            $name = 'Contrat_' . $formulaire->prenom . '_' . $formulaire->nom . '.pdf';
            $name = str_replace(
                [' ', 'é', 'è', 'ê', 'à', 'ç', ','],
                ['_', 'e', 'e', 'e', 'a', 'c', ''],
                $name
            );

            // Mettre à jour le modèle
            $formulaire->update([
                'statut_certificat' => 'Imprimé',
                'updated_by' => Auth::user()->id,
            ]);

            // Stream vers le navigateur
            return $dompdf->stream($name, ['Attachment' => true]);
        } catch (\Exception $e) {
            Alert::error('Erreur', 'Une erreur est survenue lors de la génération du PDF.');
            return redirect()->back();
        }
    }

    public function editCertificat($id)
    {
        $formulaire = Formulaire::findOrFail($id);
        return view('formulaire.certificat', compact('formulaire'));
    }

    public function updateCertificat(Request $request, $id)
    {
        $formulaire = Formulaire::findOrFail($id);
        // Validation
        $request->validate([
            'certificat_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048', // 📂 Upload du certificat
        ]);

        if ($request->hasFile('certificat_file')) {
            $uploadedFile = $request->file('certificat_file');

            // 🔹 Supprimer l'ancien fichier s'il existe
            if ($formulaire->certificat_file && Storage::disk('public')->exists($formulaire->certificat_file)) {
                Storage::disk('public')->delete($formulaire->certificat_file);
            }
            // Nettoyer le nom du fichier
            $filename = preg_replace("/[^A-Za-z0-9]/", '', pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME));
            $filename = 'Certificat_' . time() . '_' . str_replace(' ', '-', $filename) . '.' . $uploadedFile->getClientOriginalExtension();

            // Dossier cible dans le disque public
            $folder = 'certificats'; // 👉 dossier spécifique pour les certificats

            // Créer le dossier s'il n'existe pas
            if (!Storage::disk('public')->exists($folder)) {
                Storage::disk('public')->makeDirectory($folder);
            }

            // Stocker le fichier
            $filePath = $uploadedFile->storeAs($folder, $filename, 'public');

            // Mettre à jour le modèle
            $formulaire->update([
                'certificat_file' => $filePath,
                'statut_certificat' => 'Nouveau',
                'users_id' => Auth::user()->id,
            ]);
        }


        return redirect()->route('formulaires.certificat.edit', $formulaire->id)
            ->with('status', 'Certificat d’inscription téléversé avec succès.');
    }
}
