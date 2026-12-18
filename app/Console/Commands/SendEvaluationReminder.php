<?php
/* namespace App\Console\Commands;

use App\Mail\EvaluationReminderDECMail;
use App\Models\Formation;
use App\Models\User; // Ou le bon modèle qui contient la date de l'évaluation
use App\Services\BrevoMailer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;


// À créer

class SendEvaluationReminder extends Command
{
    protected $signature   = 'email:send-evaluation-reminders';
    protected $description = 'Envoie un rappel à la DEC pour les évaluations à venir';

    public function handle()
    {
        $now      = now()->startOfDay();     // Date du jour sans l'heure
        $todayAt8 = now()->setTime(8, 20, 0); // Aujourd'hui à 08h20

        // Dates cibles
        $dateJmoins5 = $now->copy()->addDays(5);
        $dateJmoins4 = $now->copy()->addDays(4);
        $dateJmoins3 = $now->copy()->addDays(3);
        $dateJmoins2 = $now->copy()->addDays(2);
        $dateJmoins1 = $now->copy()->addDay();
        $dateJ       = $now;

        // Vérifie si on est aujourd’hui à 08h
        $isTodayAt8 = now()->format('H:i') === '08:20';

        // Regrouper les dates cibles
        $dates = [
            'dans 5 jours' => $dateJmoins5,
            'dans 4 jours' => $dateJmoins4,
            'dans 3 jours' => $dateJmoins3,
            'dans 2 jours' => $dateJmoins2,
            'demain'       => $dateJmoins1,
        ];

        if ($isTodayAt8) {
            $dates['Aujourd\'hui'] = $dateJ;
        }

        foreach ($dates as $label => $targetDate) {
            $formations = Formation::whereDate('date_pv', $targetDate)->get();

            if ($formations->isEmpty()) {
                $this->info("Aucune formation à évaluer le {$targetDate->format('d/m/Y')} ({$label}).");
                continue;
            }

            foreach ($formations as $formation) {
                // 📌 Tu peux choisir l’un des deux blocs :

                // Bloc 2 : Emails fixes (décommente si tu préfères)
                $emails = array_filter(array_merge([
                    'ouly.toure@onfp.sn',
                    'dado.toure@onfp.sn',
                    'amsatou.paye@onfp.sn',
                    'lamine.badji@onfp.sn',
                    'ramet.ndiaye@onfp.sn',
                    // 'bara.lo@onfp.sn',
                    'mamebigue.ciss@onfp.sn',
                    'gorgui.ndiaye@onfp.sn',
                    'mohamadou.soumare@onfp.sn',
                    's.fall@onfp.sn',
                    'elhadjigorgui.diouf@onfp.sn',
                    $formation?->ingenieur?->user?->email,
                ], $formation?->onfpevaluateurs?->pluck('email')->toArray() ?? []));

                if (! empty($emails)) {
                    $usersDEC = User::whereIn('email', $emails)->get();

                    // Notification::send($usersDEC, new EvaluationReminderDEC($formation, $label));
                    Mail::to($usersDEC)->send(new EvaluationReminderDECMail($formation, $label));
                }

            }

            $this->info("Rappels envoyés pour les évaluations du {$targetDate->format('d/m/Y')} ({$label}).");
        }
    }
} */

/* namespace App\Console\Commands;

use App\Models\Formation;
use Illuminate\Console\Command;
use App\Services\BrevoMailer;

class SendEvaluationReminder extends Command
{
    protected $signature   = 'email:send-evaluation-reminders';
    protected $description = 'Envoie un rappel à la DEC pour les évaluations à venir via Brevo';

    public function handle()
    {
        $now = now()->startOfDay();
        $currentTime = now()->format('H:i');

        $mailer = app(BrevoMailer::class);

        // Dates pour rappel
        $dates = [
            'dans 2 jours' => $now->copy()->addDays(2),
            'demain'       => $now->copy()->addDay(),
        ];

        if ($currentTime === 8 && now()->minute === 10) {
            $dates["Aujourd'hui"] = $now;
        }

        foreach ($dates as $label => $targetDate) {

            $formations = Formation::with(['ingenieur.user', 'onfpevaluateurs'])
                ->whereDate('date_pv', $targetDate)
                ->get();

            if ($formations->isEmpty()) {
                $this->info("Aucune formation à évaluer le {$targetDate->format('d/m/Y')} ({$label}).");
                continue;
            }

            foreach ($formations as $formation) {

                $emails = collect([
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
                    'a.drame@onfp.sn',
                    'elhadjigorgui.diouf@onfp.sn',
                    'kanealkhalifa94@gmail.com',
                    'luneba.ab@gmail.com',
                    'fatou.ba@onfp.sn',
                    'gibrile.faye@onfp.sn',
                    'mameawa.ndoye@onfp.sn',

                    // Chef de direction de l'ingénieur
                    data_get($formation, 'ingenieur.user.employee.direction.chef.user.email'),

                    // Ingénieur
                    data_get($formation, 'ingenieur.user.email'),
                ])
                    ->merge($formation->onfpevaluateurs?->pluck('email') ?? collect())
                    ->filter(fn($email) => filled($email))
                    ->unique()
                    ->sort()
                    ->values();

                if ($emails->isEmpty()) {
                    $this->warn("Aucun destinataire pour la formation #{$formation->id}");
                    continue;
                }

                $subject = sprintf(
                    'Rappel évaluation : %s (%s)',
                    $formation->intitule,
                    $label
                );

                $htmlContent = view('emails.evaluation-reminder-dec', [
                    'formation' => $formation,
                    'label'     => $label,
                ])->render();

                foreach ($emails as $email) {
                    try {
                        $mailer->sendEmail(
                            [
                                'email' => $email,
                                'name'  => 'Destinataire',
                            ],
                            $subject,
                            $htmlContent
                        );

                        $this->info("✔ {$email}");
                    } catch (\Throwable $e) {
                        $this->error("✖ {$email} : {$e->getMessage()}");
                    }
                }
            }
        }

        $this->info("Processus terminé via Brevo.");

        return Command::SUCCESS;
    }
} */


namespace App\Console\Commands;

use App\Models\Formation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendEvaluationReminder extends Command
{
    protected $signature = 'email:send-evaluation-reminders';

    protected $description = 'Envoie les rappels à la DEC pour les évaluations à venir via SMTP';

    public function handle()
    {
        $now = now()->startOfDay();
        $currentTime = now()->format('H:i');

        // Dates des rappels
        $dates = [
            'dans 2 jours' => $now->copy()->addDays(2),
            'demain'       => $now->copy()->addDay(),
        ];

        // Rappel le jour même à 08h10
        if ($currentTime === '08:10') {
            $dates["Aujourd'hui"] = $now->copy();
        }

        foreach ($dates as $label => $targetDate) {

            $formations = Formation::with([
                'ingenieur.user.employee.direction.chef.user',
                'onfpevaluateurs',
            ])
                ->whereDate('date_pv', $targetDate->toDateString())
                ->get();

            if ($formations->isEmpty()) {
                $this->info(
                    "Aucune formation à évaluer le {$targetDate->format('d/m/Y')} ({$label})."
                );

                continue;
            }

            foreach ($formations as $formation) {

                // Destinataires fixes et dynamiques
                $emails = collect([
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
                    'a.drame@onfp.sn',
                    'elhadjigorgui.diouf@onfp.sn',
                    'kanealkhalifa94@gmail.com',
                    'luneba.ab@gmail.com',
                    'fatou.ba@onfp.sn',
                    'gibrile.faye@onfp.sn',
                    'mameawa.ndoye@onfp.sn',

                    // Chef de direction de l'ingénieur
                    data_get(
                        $formation,
                        'ingenieur.user.employee.direction.chef.user.email'
                    ),

                    // Ingénieur de formation
                    data_get($formation, 'ingenieur.user.email'),
                ])
                    ->merge(
                        $formation->onfpevaluateurs?->pluck('email') ?? collect()
                    )
                    ->filter(fn ($email) => filled($email))
                    ->map(fn ($email) => strtolower(trim($email)))
                    ->filter(fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
                    ->unique()
                    ->sort()
                    ->values();

                if ($emails->isEmpty()) {
                    $this->warn(
                        "Aucun destinataire pour la formation #{$formation->id}"
                    );

                    continue;
                }

                // Sujet du courriel
                $subject = sprintf(
                    'Rappel évaluation : %s (%s)',
                    $formation->intitule,
                    $label
                );

                // Génération du contenu HTML
                $htmlContent = view('emails.evaluation-reminder-dec', [
                    'formation' => $formation,
                    'label'     => $label,
                ])->render();

                // Envoi individuel via le SMTP Gmail configuré dans Laravel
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

                        $this->info("✔ Rappel envoyé à {$email}");

                    } catch (Throwable $e) {
                        Log::error(
                            'Erreur envoi rappel évaluation DEC',
                            [
                                'formation_id' => $formation->id,
                                'destinataire' => $email,
                                'label'        => $label,
                                'erreur'       => $e->getMessage(),
                            ]
                        );

                        $this->error(
                            "✖ {$email} : {$e->getMessage()}"
                        );
                    }
                }
            }

            $this->info(
                "Rappels traités pour les évaluations du {$targetDate->format('d/m/Y')} ({$label})."
            );
        }

        $this->info('Processus terminé via SMTP.');

        return Command::SUCCESS;
    }
}
