<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Formulaire extends Model
{
    use HasFactory;

    protected $table = 'formulaires';

    protected $fillable = [
        'cin',
        'civilite',
        'prenom',
        'nom',
        'date_naissance',
        'lieu_naissance',
        'email',
        'telephone',
        'telephone_secondaire',
        'adresse',
        'dernier_diplome',
        'nom_etablissement',
        'region',
        'formation',
        'diplome_vise',
        'montant_inscription',
        'montant_mensualite',
        'montant_unique',
        'duree',
        'handicape',
        'type_handicap',
        'orphelin',
        'type_orphelin',
        'facture_file',
        'cin_file',
        'diplome',
        'cv',
        'statut',
        'certificat_file',
        'responsable_etablieement',
        'adresse_etablessement',
        'telephone_etablissement',
        'annee_scolaire',
        'montant_onfp',
        'statut_certificat',
        'users_id',
        'created_by',
        'update_by',
        'autre_1',
        'autre_2',

    ];

    protected $casts = [
        'montant_inscription' => 'decimal:2',
        'montant_mensualite'  => 'decimal:2',
        'montant_unique'      => 'decimal:2',
        'date_naissance'      => 'date',
    ];

  protected static function booted()
{
    static::creating(function ($f) {
        $f->uuid ??= (string) Str::uuid();
    });

    // Répare automatiquement une ancienne ligne sans uuid lors d'une mise à jour
    static::saving(function ($f) {
        if (empty($f->uuid)) {
            $f->uuid = (string) Str::uuid();
        }
    });
}

    public function getRouteKeyName()
    {
        return 'uuid';
    }

    // Dans app/Models/Formulaire.php
    public function getFileUrl($field)
    {
        $filePath = $this->$field ?? null;
        if ($filePath) {
            return asset('storage/' . $filePath);
        }
        return null;
    }

    public function historiques()
    {
        return $this->hasMany(HistoriquePriseEnCharge::class);
    }

    public function updatedByUser()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


    // Dans la classe
    public const RESPONSABLES = [
        'Monsieur le Directeur général'   => 'Le Directeur général',
        'Madame la Directrice générale'   => 'La Directrice générale',
        'Monsieur le Directeur'           => 'Le Directeur',
        'Madame la Directrice'            => 'La Directrice',
        'Monsieur le Doyen'               => 'Le Doyen',
        'Madame la Doyenne'               => 'La Doyenne',
        'Monsieur le Proviseur'           => 'Le Proviseur',
        'Madame la Proviseure'            => 'La Proviseure',
    ];

    public function getTitreResponsableAttribute(): string
    {
        $texte = $this->normaliser($this->responsable_etablieement);
        $madame = str_starts_with($texte, 'madame');

        // L'ordre compte : « directeur général » avant « directeur »
        $titres = [
            '/\bdirect(eur|rice) generale?\b/' => ['Le Directeur général', 'La Directrice générale'],
            '/\bdirect(eur|rice)\b/'           => ['Le Directeur', 'La Directrice'],
            '/\bdoyen(ne)?\b/'                 => ['Le Doyen', 'La Doyenne'],
            '/\bproviseure?\b/'                => ['Le Proviseur', 'La Proviseure'],
        ];

        foreach ($titres as $motif => [$masculin, $feminin]) {
            if (preg_match($motif, $texte)) {
                return $madame ? $feminin : $masculin;
            }
        }

        return $madame ? 'La Responsable' : 'Le Responsable';
    }

    private function normaliser(?string $texte): string
    {
        return (string) Str::of($texte ?? '')->ascii()->lower()->squish();
    }

    public function certificatModifiable(): bool
{
    // Aucun statut = premier téléversement, donc autorisé
    return blank($this->statut_certificat)
        || in_array($this->statut_certificat, ['Nouveau', 'Rejeté'], true);
}
}
