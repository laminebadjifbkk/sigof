<?php

// app/Http/Controllers/FormationStartController.php

/* namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\FormationStartNotification;
use App\Models\Formation;
use App\Services\BrevoMailer;
use Illuminate\Support\Facades\Mail;
use RealRashid\SweetAlert\Facades\Alert;



class FormationStartController extends Controller
{
    public function send(Formation $formation)
    {
        Alert::warning("En raison de soucis techniques auprès de SENUM SA, l’envoi automatique des mails de démarrage est temporairement indisponible.
Nous vous prions de bien vouloir les transmettre directement via votre messagerie, le temps que la situation soit rétablie.");

        return redirect()->back();

        // Liste des destinataires fixes + l’ingénieur lié
        $emails = array_filter(array_merge([
            'ouly.toure@onfp.sn',
            'dado.toure@onfp.sn',
            'amsatou.paye@onfp.sn',
            'lamine.badji@onfp.sn',
            // 'bara.lo@onfp.sn',
            'SerigneMansourSy.FALL@onfp.sn',
            // 'aissatou.deme@tresor.gouv.sn',
            'MaimounaGadio.AW@onfp.sn',
            'ramet.ndiaye@onfp.sn',
            'seckseynabou27@gmail.com',
            'seynabou.seck@onfp.sn',
            'mamebigue.ciss@onfp.sn',
            'gorgui.ndiaye@onfp.sn',
            'mohamadou.soumare@onfp.sn',
            's.fall@onfp.sn',
            'elhadjigorgui.diouf@onfp.sn',
            $formation?->ingenieur?->user?->email,
        ]));

        // Envoi du mail à chaque destinataire
        foreach ($emails as $email) {
            Mail::to($email)->send(new FormationStartNotification($formation, "Aujourd'hui"));
        }

        // Exemple : activer la formation
        $formation->statut = 'En cours';
        $formation->save();

        return back()->with('success', 'Mails envoyés avec succès aux bénéficiaires.');
    }
} */

namespace App\Http\Controllers;

use App\Models\Formation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use RealRashid\SweetAlert\Facades\Alert;
use Throwable;

class FormationStartController extends Controller
{
    public function send(Formation $formation)
    {
        // Vérifier que la date de début est renseignée
        if (empty($formation->date_debut)) {
            Alert::error(
                'Désolé !',
                "La date de démarrage de la formation n'est pas renseignée."
            );

            return redirect()->back();
        }

        // Vérifier que la date de début est atteinte
        if ($formation->date_debut->isFuture()) {
            Alert::error(
                'Désolé !',
                "Vous ne pouvez pas mettre cette formation en cours tant que sa date de démarrage ({$formation->date_debut->format('d/m/Y')}) n'est pas encore arrivée."
            );

            return redirect()->back();
        }

        // Charger les relations nécessaires
        $formation->loadMissing([
            'ingenieur.user.employee.direction.chef.user',
            'onfpevaluateurs',
            'module',
            'collectivemodule',
        ]);

        $label = '';

        // Destinataires fixes
        $defaultEmails = [
            'lamine.badji@onfp.sn',
            'dado.toure@onfp.sn',
            'amsatou.paye@onfp.sn',
            'SerigneMansourSy.FALL@onfp.sn',
            'MaimounaGadio.AW@onfp.sn',
            'ramet.ndiaye@onfp.sn',
            'ajaafaatusaar@gmail.com',
            'sambeboubacar@gmail.com',
            'seckseynabou27@gmail.com',
            'seynabou.seck@onfp.sn',
            'mamebigue.ciss@onfp.sn',
            'gorgui.ndiaye@onfp.sn',
            'mohamadou.soumare@onfp.sn',
            's.fall@onfp.sn',
            'elhadjigorgui.diouf@onfp.sn',
            'kanealkhalifa94@gmail.com',
            'luneba.ab@gmail.com',
            'fatou.ba@onfp.sn',
            'gibrile.faye@onfp.sn',
            'mameawa.ndoye@onfp.sn',
        ];

        // Destinataires fixes et dynamiques
        $emails = collect($defaultEmails)
            ->merge([
                data_get($formation, 'ingenieur.user.email'),
                data_get(
                    $formation,
                    'ingenieur.user.employee.direction.chef.user.email'
                ),
            ])
            ->merge(
                $formation->onfpevaluateurs?->pluck('email') ?? collect()
            )
            ->filter(fn ($email) => filled($email))
            ->map(fn ($email) => strtolower(trim($email)))
            ->filter(fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
            ->unique()
            ->values();

        if ($emails->isEmpty()) {
            Alert::error(
                'Erreur',
                'Aucun destinataire valide pour cette formation.'
            );

            return redirect()->back();
        }

        // Déterminer le module
        $moduleName = data_get($formation, 'module.name')
            ?? data_get($formation, 'collectivemodule.module')
            ?? 'Module non défini';

        // Générer le contenu HTML
        $htmlContent = view('emails.formation-start', [
            'formation' => $formation,
            'label'     => $label,
        ])->render();

        $subject = "Démarrage formation : {$moduleName} {$label}";

        $successCount = 0;
        $errorCount = 0;

        // Envoi individuel via Gmail SMTP
        foreach ($emails as $email) {
            try {
                Mail::html($htmlContent, function ($message) use (
                    $email,
                    $subject
                ) {
                    $message
                        ->to($email)
                        ->subject($subject);
                });

                $successCount++;

            } catch (Throwable $e) {
                $errorCount++;

                Log::error('Erreur envoi mail démarrage formation', [
                    'formation_id' => $formation->id,
                    'destinataire' => $email,
                    'erreur'       => $e->getMessage(),
                ]);
            }
        }

        // Mise à jour du statut
        $formation->update([
            'statut' => 'En cours',
        ]);

        // Résultat de l'envoi
        if ($errorCount === 0) {
            Alert::success(
                'Succès',
                "Formation mise en cours. {$successCount} courriel(s) envoyé(s) avec succès."
            );
        } else {
            Alert::warning(
                'Attention',
                "{$successCount} courriel(s) envoyé(s), {$errorCount} échec(s). Consultez les journaux pour plus de détails."
            );
        }

        return redirect()->back();
    }
}
