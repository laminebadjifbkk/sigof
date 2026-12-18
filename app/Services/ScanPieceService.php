<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

class ScanPieceService
{
    /** Empile le recto et le verso dans un seul JPEG et renvoie son contenu. */
    public function fusionner(string $recto, string $verso, int $largeur = 1200): string
    {
        $images = [];
        foreach ([$recto, $verso] as $chemin) {
            $source = @imagecreatefromstring(file_get_contents($chemin));
            if (! $source) {
                throw new RuntimeException('Image illisible.');
            }
            $images[] = imagescale($source, $largeur);
        }

        $marge = 20;
        $hauteur = imagesy($images[0]) + imagesy($images[1]) + 3 * $marge;
        $toile = imagecreatetruecolor($largeur + 2 * $marge, $hauteur);
        imagefill($toile, 0, 0, imagecolorallocate($toile, 255, 255, 255));

        $y = $marge;
        foreach ($images as $image) {
            imagecopy($toile, $image, $marge, $y, 0, 0, imagesx($image), imagesy($image));
            $y += imagesy($image) + $marge;
        }

        ob_start();
        imagejpeg($toile, null, 85);

        return ob_get_clean();
    }

    /** Lit les informations avec Tesseract, installé sur le serveur (aucun envoi externe). */
    public function extraire(string $jpeg): array
    {
        $image = imagescale(imagecreatefromstring($jpeg), 2480);
        imagefilter($image, IMG_FILTER_GRAYSCALE);

        $fichier = tempnam(sys_get_temp_dir(), 'cni');
        try {
            imagepng($image, $fichier);
            $ocr = new Process(['tesseract', $fichier, 'stdout', '-l', 'fra', '--psm', '6']);
            $ocr->setTimeout(60);
            $ocr->mustRun();
        } finally {
            @unlink($fichier);
        }

        return $this->analyser($ocr->getOutput());
    }

    /** Extrait les champs du texte reconnu. */
    public function analyser(string $texte): array
    {
        $lignes = array_values(array_filter(array_map('trim', explode("\n", $texte))));
        $alertes = [];
        $r = ['nin' => '', 'prenom' => '', 'nom' => '', 'date_naissance' => '',
            'lieu_naissance' => '', 'civilite' => '', 'adresse' => ''];
        $sexe = '';

        foreach ($lignes as $i => $ligne) {
            $mrz = str_replace(' ', '', $ligne);

            // MRZ ligne 2 : AAMMJJ, clé de contrôle, sexe
            if (preg_match('/^(\d{6})(\d)([MF])\d{7}/', $mrz, $m)) {
                $sexe = $m[3];
                if ($this->cle($m[1]) === (int) $m[2]) {
                    $siecle = substr($m[1], 0, 2) > date('y') ? '19' : '20';
                    $r['date_naissance'] = substr($m[1], 4, 2).'/'.substr($m[1], 2, 2).'/'.$siecle.substr($m[1], 0, 2);
                }
            }

            // MRZ ligne 3 : NOM<<PRENOMS
            if (preg_match('/^([A-Z]+(?:<[A-Z]+)*)<<([A-Z]{2,}(?:<[A-Z]{2,})*)</', $mrz, $m)) {
                $r['nom'] = str_replace('<', ' ', $m[1]);
                $prenoms = array_filter(explode('<', $m[2]), fn ($p) => trim($p, 'K') !== '');
                $r['prenom'] = implode(' ', $prenoms);
            }

            if (preg_match('/\bNIN\D{0,3}(\d[\d ]{11,18})/', $ligne, $m)) {
                $r['nin'] = str_replace(' ', '', $m[1]);
            }

            // Recto : le lieu de naissance est deux lignes sous la date de naissance
            if ($r['lieu_naissance'] === '' && preg_match('#\d{2}/\d{2}/\d{4}\s+[MF]\b#', $ligne)) {
                $r['lieu_naissance'] = $this->valeur($lignes[$i + 2] ?? '');
            }

            // Recto : l'adresse suit le libellé « Adresse du domicile », souvent mal lu
            if (preg_match('/cile\b|adress/i', $ligne)) {
                $r['adresse'] = $this->valeur($lignes[$i + 1] ?? '');
            }
        }

        $r['civilite'] = ['M' => 'M.', 'F' => 'Mme'][$sexe] ?? '';

        if (! preg_match('/^\d{13,14}$/', $r['nin'])) {
            $r['nin'] = '';
        } elseif (! in_array($r['nin'][0], ['1', '2']) && $sexe !== '') {
            // Tesseract confond souvent le « 1 » initial avec un « 4 »
            $r['nin'][0] = $sexe === 'M' ? '1' : '2';
            $alertes[] = 'premier chiffre du NIN corrigé';
        }
        if ($r['nin'] !== '') {
            $alertes[] = 'comparez le NIN avec la carte';
        }

        return $r + ['alertes' => $alertes];
    }

    /** Garde le début de ligne écrit en majuscules et ignore le bruit autour. */
    private function valeur(string $ligne): string
    {
        $mots = [];
        foreach (preg_split('/\s+/', preg_replace('/^[^\p{Lu}\d]+/u', '', $ligne)) as $mot) {
            if (! preg_match("/^[\p{Lu}\d.'\/-]+$/u", $mot)) {
                break;
            }
            $mots[] = $mot;
        }

        return implode(' ', $mots);
    }

    /** Clé de contrôle MRZ (poids 7-3-1). */
    private function cle(string $chiffres): int
    {
        $somme = 0;
        foreach (str_split($chiffres) as $i => $c) {
            $somme += (int) $c * [7, 3, 1][$i % 3];
        }

        return $somme % 10;
    }

    /** Enregistre le fichier fusionné en zone temporaire et renvoie un jeton. */
    public function garderTemporairement(string $jpeg): string
    {
        $jeton = (string) Str::uuid();
        $chemin = "scans/tmp/{$jeton}.jpg";
        Storage::disk('local')->put($chemin, $jpeg);
        session()->put("scans.{$jeton}", $chemin);

        return $jeton;
    }

    /** À appeler après la création de la demande : déplace le fichier et renvoie son chemin. */
    public function finaliser(?string $jeton): ?string
    {
        if (! $jeton || ! Str::isUuid($jeton)) {
            return null;
        }

        $source = session()->pull("scans.{$jeton}");
        if (! $source || ! Storage::disk('local')->exists($source)) {
            return null;
        }

        $destination = "uploads/CIN-{$jeton}.jpg";
        Storage::disk('public')->put($destination, Storage::disk('local')->get($source));
        Storage::disk('local')->delete($source);

        return $destination;
    }
    /** Découpe la photo du visage sur le recto et la garde temporairement. */
public function extrairePhoto(string $recto, string $jeton): string
{
    $carte = imagecreatefromstring(file_get_contents($recto));
    $l = imagesx($carte);
    $h = imagesy($carte);
    $visage = imagecrop($carte, [
        'x' => (int) ($l * 0.06), 'y' => (int) ($h * 0.36),
        'width' => (int) ($l * 0.20), 'height' => (int) ($h * 0.45),
    ]);

    ob_start();
    imagejpeg(imagescale($visage, 300), null, 90);
    $jpeg = ob_get_clean();

    Storage::disk('local')->put("scans/tmp/{$jeton}-photo.jpg", $jpeg);
    session()->put("photos.{$jeton}", "scans/tmp/{$jeton}-photo.jpg");

    return 'data:image/jpeg;base64,'.base64_encode($jpeg);
}

public function finaliserPhoto(?string $jeton): ?string
{
    if (! $jeton || ! Str::isUuid($jeton)) {
        return null;
    }

    $source = session()->pull("photos.{$jeton}");
    if (! $source || ! Storage::disk('local')->exists($source)) {
        return null;
    }

    $destination = "avatars/CIN-{$jeton}.jpg";
    Storage::disk('public')->put($destination, Storage::disk('local')->get($source));
    Storage::disk('local')->delete($source);

    return $destination;
}
}
