<?php

namespace App\Console\Commands;

use App\Models\Formation;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendFormationStartEmail extends Command
{
    protected $signature = 'notify:formation-start';

    protected $description = 'Notifier le démarrage des formations';

    public function handle()
    {
        $now = now();

        // Dates à traiter : demain
        $dates = [
            'Demain' => $now->copy()->addDay(),
        ];

        // Entre 08h00 et 09h59 : ajouter aujourd'hui
        if ($now->hour >= 8 && $now->hour <= 9) {
            $dates["Aujourd'hui"] = $now->copy();
        }

        foreach ($dates as $label => $targetDate) {

            $formations = Formation::with([
                'ingenieur.user',
                'module',
                'collectivemodule',
                'ingenieur.user.employee.direction.chef.user',
                'onfpevaluateurs',
            ])
                ->whereDate('date_debut', $targetDate->toDateString())
                ->get();

            if ($formations->isEmpty()) {
                $this->warn(
                    "Aucune formation ne démarre le "
                    . $targetDate->format('d/m/Y')
                    . " ({$label})"
                );

                continue;
            }

            // Destinataires fixes
            $defaultRecipients = collect([
                'lamine.badji@onfp.sn',
                /* 'dado.toure@onfp.sn',
                'amsatou.paye@onfp.sn',
                'SerigneMansourSy.FALL@onfp.sn',
                'MaimounaGadio.AW@onfp.sn',
                'ramet.ndiaye@onfp.sn',
                'ajaafatusaar@gmail.com',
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
                'mameawa.ndoye@onfp.sn', */
            ]);

            foreach ($formations as $formation) {

                // Destinataires fixes + destinataires liés à la formation
                $emails = $defaultRecipients
                    ->merge([
                        // Ingénieur responsable
                        data_get($formation, 'ingenieur.user.email'),

                        // Chef de la direction de l'ingénieur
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
                    ->filter(
                        fn ($email) => filter_var(
                            $email,
                            FILTER_VALIDATE_EMAIL
                        )
                    )
                    ->unique()
                    ->sort()
                    ->values();

                if ($emails->isEmpty()) {
                    $this->warn(
                        "Aucun destinataire pour la formation #{$formation->id}"
                    );

                    continue;
                }

                // Intitulé du module
                $moduleName = data_get($formation, 'module.name')
                    ?? data_get($formation, 'collectivemodule.module')
                    ?? 'Module non défini';

                // Objet du courriel
                $subject = sprintf(
                    'Démarrage formation : %s (%s)',
                    $moduleName,
                    $label
                );

                // Contenu HTML
                $htmlContent = view('emails.formation-start', [
                    'formation' => $formation,
                    'label'     => $label,
                ])->render();

                // Envoi individuel via Gmail SMTP (Laravel Mail)
                foreach ($emails as $email) {

                    try {
                        Mail::html($htmlContent, function ($message) use (
                            $email,
                            $subject
                        ) {
                            $message->to($email)
                                ->subject($subject);
                        });

                        $this->info("✔ {$email} | {$moduleName}");

                    } catch (Throwable $e) {

                        Log::error(
                            'Erreur envoi notification démarrage formation',
                            [
                                'formation_id' => $formation->id,
                                'destinataire' => $email,
                                'module'       => $moduleName,
                                'erreur'       => $e->getMessage(),
                            ]
                        );

                        $this->error(
                            "✖ {$email} | {$moduleName} : {$e->getMessage()}"
                        );
                    }
                }
            }

            $this->line(
                "Notifications traitées pour "
                . $targetDate->format('d/m/Y')
                . " ({$label})"
            );
        }

        $this->info('Commande terminée.');

        return Command::SUCCESS;
    }
}


/* namespace App\Console\Commands;

use App\Models\Formation;
use App\Services\BrevoMailer;
use Illuminate\Console\Command;

class SendFormationStartEmail extends Command
{
    protected $signature = 'notify:formation-start';
    protected $description = 'Notifier le démarrage des formations';

    public function handle()
    {
        $now = now();

        // Dates à traiter : veille + aujourd'hui
        $dates = [
            'Demain' => $now->copy()->addDay(),
        ];

        // Entre 08h et 09h59 → ajouter aujourd'hui
        if ($now->hour >= 8 && $now->hour <= 9) {
            $dates["Aujourd'hui"] = $now;
        }

        $mailer = app(BrevoMailer::class);

        foreach ($dates as $label => $targetDate) {

            $formations = Formation::with([
                'ingenieur.user',
                'module',
                'collectivemodule'
            ])
                ->whereDate('date_debut', $targetDate->toDateString())
                ->get();

            if ($formations->isEmpty()) {
                $this->warn(
                    "Aucune formation ne démarre le "
                        . $targetDate->format('d/m/Y')
                        . " ({$label})"
                );
                continue;
            }

            // À déclarer une seule fois avant le foreach($formations)
            $defaultRecipients = collect([
                'lamine.badji@onfp.sn',
                'dado.toure@onfp.sn',
                'amsatou.paye@onfp.sn',
                'SerigneMansourSy.FALL@onfp.sn',
                'MaimounaGadio.AW@onfp.sn',
                'ramet.ndiaye@onfp.sn',
                'ajaafatusaar@gmail.com',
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
            ]);

            foreach ($formations as $formation) {
                $emails = $defaultRecipients
                    ->merge([
                        // Ingénieur
                        data_get($formation, 'ingenieur.user.email'),

                        // Chef de la direction de l'ingénieur
                        data_get($formation, 'ingenieur.user.employee.direction.chef.user.email'),
                    ])
                    ->merge($formation->onfpevaluateurs?->pluck('email') ?? collect())
                    ->filter(fn($email) => filled($email))
                    ->map(fn($email) => strtolower(trim($email)))
                    ->filter(fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
                    ->unique()
                    ->sort()
                    ->values();

                if ($emails->isEmpty()) {
                    $this->warn("Aucun destinataire pour la formation #{$formation->id}");
                    continue;
                }

                $moduleName = data_get($formation, 'module.name')
                    ?? data_get($formation, 'collectivemodule.module')
                    ?? 'Module non défini';

                $subject = sprintf(
                    'Démarrage formation : %s (%s)',
                    $moduleName,
                    $label
                );

                $htmlContent = view('emails.formation-start', [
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

                        $this->info("✔ {$email} | {$moduleName}");
                    } catch (\Throwable $e) {
                        $this->error("✖ {$email} | {$moduleName} : {$e->getMessage()}");
                    }
                }
            }

            $this->line(
                "Notifications traitées pour "
                    . $targetDate->format('d/m/Y')
                    . " ({$label})"
            );
        }

        $this->info("Commande terminée.");

        return Command::SUCCESS;
    }
} */
