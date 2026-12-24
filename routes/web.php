<?php

use App\Http\Controllers\ActiviteQuotidienneController;
use App\Http\Controllers\AntenneController;
use App\Http\Controllers\ArriveController;
use App\Http\Controllers\ArrondissementController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AttestationController;
use App\Http\Controllers\Auth\AuthenticatedCandidateSessionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\CandidatePasswordResetController;
use App\Http\Controllers\Auth\RegisteredCandidateController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BudgetLabelController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\CollectiveController;
use App\Http\Controllers\CollectivemoduleController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommissionagrementController;
use App\Http\Controllers\CommissionmembreController;
use App\Http\Controllers\CommuneController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ConventionController;
use App\Http\Controllers\CourrierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DecisionController;
use App\Http\Controllers\DecretController;
use App\Http\Controllers\DemandeurController;
use App\Http\Controllers\DepartController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\DetfBudgetItemController;
use App\Http\Controllers\DetfController;
use App\Http\Controllers\DirectionController;
use App\Http\Controllers\DomaineController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\EmailFormationController;
use App\Http\Controllers\EmargementcollectiveController;
use App\Http\Controllers\EmargementController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\EvaluateurController;
use App\Http\Controllers\FeuillepresencecollectiveController;
use App\Http\Controllers\FeuillepresenceController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FonctionController;
use App\Http\Controllers\FormationController;
use App\Http\Controllers\FormationStartController;
use App\Http\Controllers\FormulaireController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\IndemniteController;
use App\Http\Controllers\IndividuelleController;
use App\Http\Controllers\IngenieurController;
use App\Http\Controllers\InscriptioncontactController;
use App\Http\Controllers\InterneController;
use App\Http\Controllers\LettrevaluationController;
use App\Http\Controllers\ListecollectiveController;
use App\Http\Controllers\LocaliteController;
use App\Http\Controllers\LoiController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\NomminationController;
use App\Http\Controllers\OnfpevaluateurController;
use App\Http\Controllers\OperateurcategorieController;
use App\Http\Controllers\OperateurController;
use App\Http\Controllers\OperateureferenceController;
use App\Http\Controllers\OperateurequipementController;
use App\Http\Controllers\OperateurformateurController;
use App\Http\Controllers\OperateurlocaliteController;
use App\Http\Controllers\OperateurmoduleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ParcAffectationController;
use App\Http\Controllers\ParcChauffeurController;
use App\Http\Controllers\ParcDepenseController;
use App\Http\Controllers\ParcEmployeeMissionController;
use App\Http\Controllers\ParcMaintenanceController;
use App\Http\Controllers\ParcMissionController;
use App\Http\Controllers\ParcPleinController;
use App\Http\Controllers\ParcTypeMissionController;
use App\Http\Controllers\ParcVehiculeController;
use App\Http\Controllers\PchargeController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\PosteController;
use App\Http\Controllers\ProcesverbalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileOperateurController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\ProjetlocaliteController;
use App\Http\Controllers\ProjetmoduleController;
use App\Http\Controllers\ReferentielController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SecteurController;
use App\Http\Controllers\SMSController;
use App\Http\Controllers\SuiviPostGroupementController;
use App\Http\Controllers\SuiviPostIndividuelController;
use App\Http\Controllers\UneController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ValidationcollectiveController;
use App\Http\Controllers\ValidationformationController;
use App\Http\Controllers\ValidationIndividuelleController;
use App\Http\Controllers\ValidationmoduleController;
use App\Http\Controllers\ValidationoperateurController;
use App\Http\Controllers\Support\SupportIncidentController;
use App\Http\Controllers\Support\SupportEquipementController;
use App\Http\Controllers\Support\SupportStockDocumentController;



use App\Http\Controllers\VerificationAttestationController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\CandidatureStatutController;
use App\Http\Controllers\SessionFormationController;
use App\Http\Controllers\LanguesSpecialisationController;
use App\Http\Controllers\RapportCandidatureController;
use App\Http\Controllers\UtilisateurAdminCandidatureController;
use App\Models\Arrive;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Route;
use PhpOffice\PhpSpreadsheet\Calculation\LookupRef\Formula;


use App\Http\Controllers\OnfpActiviteTypeController;
use App\Http\Controllers\OnfpActiviteController;
use App\Http\Controllers\OnfpActiviteIndicateurController;
use App\Http\Controllers\OnfpActiviteDocumentController;
use App\Http\Controllers\OnfpSousActiviteController;
use App\Http\Controllers\OnfpTacheActiviteController;
use App\Http\Controllers\OnfpTiersController;
use App\Http\Controllers\OnfpActiviteTiersController;
use App\Http\Controllers\OnfpActiviteCommentaireController;
use App\Http\Controllers\OnfpNotificationController;
use App\Http\Controllers\OnfpActiviteTagController;
use App\Http\Controllers\OnfpDashboardController;

use App\Http\Controllers\NoteFraisController;
use App\Http\Controllers\Support\SupportTicketController;
use App\Http\Controllers\Support\SupportStockController;
use App\Http\Controllers\Support\SupportStockRapportController;
use App\Http\Controllers\Support\SupportStockCatalogueController;

use App\Http\Controllers\VerificationPriseEnChargeController;

use App\Http\Controllers\ScanPieceController;

use App\Http\Controllers\TutorielController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/* Route::middleware(['can:update,role'])->group(function () {
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
});

Route::delete('/roles/{role}', [RoleController::class, 'destroy'])
    ->middleware('can:delete,role')
    ->name('roles.destroy'); */

/* Route::middleware(['can:update,permission'])->group(function () {
    Route::get('/permissions/{permission}/edit', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::put('/permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update');
});

Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])
    ->middleware('can:delete,permission')
    ->name('permissions.destroy'); */

Route::group(['middleware' => ['XSS']], function () {




    /*
|--------------------------------------------------------------------------
| Routes SIGOF x Dakar 2026
|--------------------------------------------------------------------------
| Squelette minimal correspondant aux route() utilisés dans les vues Blade
| fournies (navbar, footer, pages, auth, dashboard). Remplacez les
| contrôleurs par les vôtres, ou adaptez les noms de route si votre
| application en a déjà (ex: si vous utilisez Laravel Breeze/Fortify pour
| l'auth, gardez leurs routes et retirez juste les doublons ci-dessous).
*/

    // ---------- Public ----------
    Route::get('/ylp', [PageController::class, 'home'])->name('ylphome');

    /* Route::get('/candidature-joj-dakar-2026', [PageController::class, 'home'])->name('ylphome'); */

    // ---------- Authentification candidat ----------
    Route::get('/connexion', [AuthenticatedCandidateSessionController::class, 'create'])->name('connexion');
    Route::post('/connexion', [AuthenticatedCandidateSessionController::class, 'store'])->name('login.attempt');
    // Si vous n'avez pas encore de flux "mot de passe oublié", pointez-le
    // temporairement vers la page de connexion pour éviter une route manquante :
    /* Route::get('/inscription', [RegisteredCandidateController::class, 'create'])->name('inscription');
    Route::post('/inscription', [RegisteredCandidateController::class, 'store'])->name('inscription.store'); */
    Route::get('/inscription', [CandidatureController::class, 'create'])->name('inscription');
    Route::post('/inscription', [CandidatureController::class, 'store'])->name('inscription.store');
    Route::get('/inscription/confirmation/{candidature}', [CandidatureController::class, 'confirmation'])
        ->name('inscription.confirmation');

    Route::get('/mot-de-passe-oublie', [CandidatePasswordResetController::class, 'request'])
        ->name('mot-de-passe.request');

    Route::post('/mot-de-passe/email', [CandidatePasswordResetController::class, 'send'])
        ->name('mot-de-passe.email');

    Route::post('/mot-de-passe/reinitialiser', [CandidatePasswordResetController::class, 'update'])
        ->name('mot-de-passe.update');

    Route::post('/candidature/statut', [CandidatureStatutController::class, 'check'])
        ->name('candidature.statut.check');

    // ---------- Espace admin (à protéger avec vos middlewares : auth, rôle admin…) ----------
    Route::middleware(['authylp', 'can:access-admin-ylp'])->group(function () {
        Route::post('/deconnexion', [AuthenticatedCandidateSessionController::class, 'destroy'])
            ->middleware('auth')
            ->name('deconnexion');
        Route::get('/admin/ylp', [DashboardController::class, 'dashboard'])->name('dashboard');
        /* Route::get('/admin/candidatures', [DashboardController::class, 'candidatures'])->name('dashboard.candidatures'); */

        Route::resource('/candidatures', CandidatureController::class)->except(['create', 'store']);
        // Route::get('/admin/traducteurs', [DashboardController::class, 'traducteurs'])->name('dashboard.traducteurs');
        // ... branchez ici les futurs liens de partials/sidebar.blade.php

        Route::patch('/candidatures/{candidature}/statut', [CandidatureController::class, 'updateStatut'])
            ->name('candidatures.statut');

        /* Route::resource('sessions-formation', SessionFormationController::class); */
        Route::resource('sessions-formation', SessionFormationController::class)
            ->parameters(['sessions-formation' => 'session']);

        Route::post('/sessions-formation/{session}/affecter', [SessionFormationController::class, 'affecterTraducteurs'])
            ->name('sessions-formation.affecter');

        Route::delete('/sessions-formation/{session}/retirer/{formationTraducteur}', [SessionFormationController::class, 'retirerTraducteur'])
            ->name('sessions-formation.retirer');
        Route::get('candidatures/langue/{langue}', [CandidatureController::class, 'parLangue'])->name('candidatures.parLangue');

        Route::resource('langues', LanguesSpecialisationController::class);
        Route::post('sessions-formation/{session}/participants/{participant}/evaluer', [SessionFormationController::class, 'evaluer'])
            ->name('sessions-formation.evaluer');

        Route::get('rapports', [RapportCandidatureController::class, 'index'])->name('rapports.index');
        Route::get('rapports/export', [RapportCandidatureController::class, 'export'])->name('rapports.export');

        // Gestion des utilisateurs admin — super-admin uniquement
        Route::resource('parametres/utilisateurs', UtilisateurAdminCandidatureController::class)
            ->names('utilisateurs');
        Route::get('parametres/utilisateurs', [UtilisateurAdminCandidatureController::class, 'index'])->name('utilisateurs.index');
        Route::get('parametres/utilisateurs/create', [UtilisateurAdminCandidatureController::class, 'create'])->name('utilisateurs.create');
        Route::post('parametres/utilisateurs', [UtilisateurAdminCandidatureController::class, 'store'])->name('utilisateurs.store');
        Route::get('parametres/utilisateurs/{utilisateur}/edit', [UtilisateurAdminCandidatureController::class, 'edit'])->name('utilisateurs.edit');
        Route::put('parametres/utilisateurs/{utilisateur}', [UtilisateurAdminCandidatureController::class, 'update'])->name('utilisateurs.update');
        Route::delete('parametres/utilisateurs/{utilisateur}', [UtilisateurAdminCandidatureController::class, 'destroy'])->name('utilisateurs.destroy');
    });


    Route::get('/', [UneController::class, 'unePage'])->name('accueil');

    Route::get('/login', [ProfileController::class, 'loginPage'])->name('login');
    Route::get('/register-page', [ProfileController::class, 'registerPage'])->name('register-page');

    Route::get('auth/google', [GoogleController::class, 'googlepage']);
    Route::get('auth/google/callback', [GoogleController::class, 'googlecallback']);

    Route::get('/register-operateur', [ProfileController::class, 'registerOperateur'])->name('register-operateur');

    Route::get('/files/merge/{id}', [FileController::class, 'mergeFiles'])
        ->name('files.merge');

    Route::get('/filesPrisencharge/merge/{id}', [FileController::class, 'filesPrisencharge'])
        ->name('filesPrisencharge.merge');



    /* Route::group(['middleware' => ['auth', 'verified']], function () { */
    Route::group(['middleware' => ['auth']], function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile/{id}', [ProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profiles/{id}', [ProfileOperateurController::class, 'update'])->name('profile.updated');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::get('/home', [UserController::class, 'homePage'])->name('home');
        Route::get('/profil', [ProfileController::class, 'profilePage'])->name('profil');
        Route::get('/user', [UserController::class, 'index'])->name('user.index');

        Route::get('/modal', [RegionController::class, 'modal'])->name('modal');
        Route::post('/updateRegion', [RegionController::class, 'updateRegion'])->name('updateRegion');
        Route::post('/rejeterIndividuelle', [IndividuelleController::class, 'rejeterIndividuelle'])->name('rejeterIndividuelle');
        Route::post('/addRegion', [RegionController::class, 'addRegion'])->name('addRegion');

        Route::post('sendWelcomeEmail', [EmailController::class, 'sendWelcomeEmail'])->name('sendWelcomeEmail');
        Route::post('sendWelcomeEmailCol', [EmailController::class, 'sendWelcomeEmailCol'])->name('sendWelcomeEmailCol');
        Route::post('sendFormationEmail', [EmailFormationController::class, 'sendFormationEmail'])->name('sendFormationEmail');
        Route::post('sendFormationEmailCol', [EmailFormationController::class, 'sendFormationEmailCol'])->name('sendFormationEmailCol');

        Route::post('sendFormationSMS', [SMSController::class, 'sendFormationSMS'])->name('sendFormationSMS');
        Route::post('sendWelcomeSMS', [SMSController::class, 'sendWelcomeSMS'])->name('sendWelcomeSMS');

        Route::put('/arrives/{arriveId}/delete', [ArriveController::class, 'destroy']);
        Route::put('/departs/{departId}/delete', [DepartController::class, 'destroy']);

        Route::get('/roles/{roleId}/give-permissions', [RoleController::class, 'addPermissionsToRole']);
        Route::put('/roles/{roleId}/give-permissions', [RoleController::class, 'givePermissionsToRole']);

        Route::get('/employes/{employeId}/give-lois', [EmployeController::class, 'addLoisToEmploye']);
        Route::put('/employes/{employeId}/give-lois', [EmployeController::class, 'giveLoisToEmploye']);

        Route::get('/employes/{employeId}/give-decrets', [EmployeController::class, 'addDecretToEmploye']);
        Route::put('/employes/{employeId}/give-decrets', [EmployeController::class, 'giveDecretToEmploye']);

        Route::get('/employes/{employeId}/give-procesverbals', [EmployeController::class, 'addProcesverbalToEmploye']);
        Route::put('/employes/{employeId}/give-procesverbals', [EmployeController::class, 'giveProcesverbalToEmploye']);

        Route::get('/employes/{employeId}/give-decisions', [EmployeController::class, 'addDecisionToEmploye']);
        Route::put('/employes/{employeId}/give-decisions', [EmployeController::class, 'giveDecisionToEmploye']);

        Route::get('/employes/{employeId}/give-articles', [EmployeController::class, 'addArticleToEmploye']);
        Route::put('/employes/{employeId}/give-articles', [EmployeController::class, 'giveArticleToEmploye']);

        Route::get('/employes/{employeId}/give-nomminations', [EmployeController::class, 'addNomminationToEmploye']);
        Route::put('/employes/{employeId}/give-nomminations', [EmployeController::class, 'giveNomminationToEmploye']);

        Route::get('/employes/{employeId}/give-indemnites', [EmployeController::class, 'addIndemniteToEmploye']);
        Route::put('/employes/{employeId}/give-indemnites', [EmployeController::class, 'giveIndemniteToEmploye']);

        Route::get('/roles/{roleName}/get-users', [RoleController::class, 'getUsersToRole']);

        Route::get('arrive-imputations/{id}', [ArriveController::class, 'arriveImputation'])->name('arrive-imputations');
        Route::post('/arrive/fetch', [ArriveController::class, 'fetch'])->name('arrive.fetch');

        Route::get('depart-imputations/{id}', [DepartController::class, 'departImputation'])->name('depart-imputations');
        Route::post('/depart/fetch', [DepartController::class, 'fetch'])->name('depart.fetch');

        Route::post('/comments/{courrier}', [CommentController::class, 'store'])->name('comments.store');
        Route::post('/commentReply/{comment}', [CommentController::class, 'storeCommentReply'])->name('comments.storeReply');

        Route::get('/showFromNotification/{courrier}/{notification}', [CourrierController::class, 'showFromNotification'])->name('courriers.showFromNotification');

        Route::post('couponArrive', [ArriveController::class, 'couponArrive'])->name('couponArrive');
        Route::post('couponDepart', [DepartController::class, 'couponDepart'])->name('couponDepart');
        Route::get('file-decision/{id}', [EmployeController::class, 'fileDecision'])->name('file-decision');

        Route::post('pvEvaluation', [FormationController::class, 'pvEvaluation'])->name('pvEvaluation');
        Route::post('pvVierge', [FormationController::class, 'pvVierge'])->name('pvVierge');
        Route::post('pvViergeCol', [FormationController::class, 'pvViergeCol'])->name('pvViergeCol');
        Route::post('ficheSuivi', [FormationController::class, 'ficheSuivi'])->name('ficheSuivi');
        Route::post('feuillePresence', [FormationController::class, 'feuillePresence'])->name('feuillePresence');
        Route::post('feuillePresenceCol', [FormationController::class, 'feuillePresenceCol'])->name('feuillePresenceCol');
        Route::post('feuillePresenceJour', [FormationController::class, 'feuillePresenceJour'])->name('feuillePresenceJour');
        Route::post('feuillePresenceJourVierge', [FormationController::class, 'feuillePresenceJourVierge'])->name('feuillePresenceJourVierge');
        Route::post('feuillePresenceColJour', [FormationController::class, 'feuillePresenceColJour'])->name('feuillePresenceColJour');
        Route::post('feuillePresenceColJourVierge', [FormationController::class, 'feuillePresenceColJourVierge'])->name('feuillePresenceColJourVierge');
        Route::post('fichePresenceJour', [FormationController::class, 'fichePresenceJour'])->name('fichePresenceJour');
        Route::post('fichePresenceColJour', [FormationController::class, 'fichePresenceColJour'])->name('fichePresenceColJour');
        Route::post('ficheSuiviPostFormation', [FormationController::class, 'ficheSuiviPostFormation'])->name('ficheSuiviPostFormation');
        Route::post('feuillePresenceTous', [FormationController::class, 'feuillePresenceTous'])->name('feuillePresenceTous');
        Route::post('feuillePresenceColTous', [FormationController::class, 'feuillePresenceColTous'])->name('feuillePresenceColTous');
        Route::post('feuillePresenceFinale', [FormationController::class, 'feuillePresenceFinale'])->name('feuillePresenceFinale');
        Route::post('feuillePresenceColFinale', [FormationController::class, 'feuillePresenceColFinale'])->name('feuillePresenceColFinale');
        Route::post('etatTransport', [FormationController::class, 'etatTransport'])->name('etatTransport');
        Route::post('etatTransportCol', [FormationController::class, 'etatTransportCol'])->name('etatTransportCol');

        Route::post('listePresence', [FormationController::class, 'listePresence'])->name('listePresence');
        Route::post('listePresenceCol', [FormationController::class, 'listePresenceCol'])->name('listePresenceCol');

        Route::post('pvEvaluationCol', [FormationController::class, 'pvEvaluationCol'])->name('pvEvaluationCol');
        Route::post('ficheSuiviCol', [FormationController::class, 'ficheSuiviCol'])->name('ficheSuiviCol');

        Route::get('notifications/', [CourrierController::class, 'notifications'])->name('notifications');
        Route::post('validationmessage', [IndividuelleController::class, 'validationsRejetMessage'])->name('validationmessage');
        Route::post('validationhistoriquepc', [FormulaireController::class, 'validationsHistotiquepc'])->name('validationhistoriquepc');
        Route::post('validationmessageop', [OperateurController::class, 'validationsRejetMessageOP'])->name('validationmessageop');

        Route::get('modulelocalite/{idmodule}/{idlocalite}', [ModuleController::class, 'modulelocalite'])->name('modulelocalite');
        Route::get('modulelocalitestatut/{idmodule}/{idlocalite}/{statut}', [ModuleController::class, 'modulelocalitestatut'])->name('modulelocalitestatut');

        Route::get('modulestatut/{statut}/{idmodule}', [ModuleController::class, 'modulestatut'])->name('modulestatut');
        Route::get('modulestatutlocalite/{idlocalite}/{idmodule}/{statut}', [ModuleController::class, 'modulestatutlocalite'])->name('modulestatutlocalite');

        Route::get('formationdemandeurs/{idformation}/{idmodule}/{idlocalite}', [FormationController::class, 'addformationdemandeurs']);
        Route::put('formationdemandeurs/{idformation}/{idmodule}/{idlocalite}', [FormationController::class, 'giveformationdemandeurs']);
        /*
        Route::get('formationemargement', [EmargementController::class, 'formationemargement'])->name('formationemargement');
        Route::post('/formation/{idformation}/emargements', [EmargementController::class, 'giveformationemargements'])->name('formationemargement'); */
        // Route GET pour afficher le formulaire
        Route::get('/formationemargement', [EmargementController::class, 'formationemargement'])->name('formation.emargement.form');
        Route::get('/formationemargementcollective', [EmargementcollectiveController::class, 'formationemargementcollective'])->name('formation.emargementcollective.form');

        // Route POST pour enregistrer les émargements
        Route::post('/formation/{idformation}/emargements', [EmargementController::class, 'giveformationemargements'])->name('formation.emargement.submit');

        /* Route::get('formationemargementcollective', [EmargementcollectiveController::class, 'formationemargementcollective'])->name('formationemargementcollective'); */
        Route::post('/formation/{idformation}/formationemargementcollective', [EmargementcollectiveController::class, 'giveformationemargementcollective'])->name('formationemargementcollective');

        Route::get('formationdemandeurscollectives/{idformation}/{idcollectivemodule}/{idlocalite}', [FormationController::class, 'addformationdemandeurscollectives']);
        Route::put('formationdemandeurscollectives/{idformation}/{idcollectivemodule}/{idlocalite}', [FormationController::class, 'giveformationdemandeurscollectives']);

        Route::get('ajouterDemandeursPresenceJourCollectives/{idformation}/{idcollectivemodule}/{idlocalite}/{idemargementcollective}', [FormationController::class, 'addajouterDemandeursPresenceJourCollectives'])->name('ajouter.presence.get');
        Route::put('ajouterDemandeursPresenceJourCollectives/{idformation}/{idcollectivemodule}/{idlocalite}/{idemargementcollective}', [FormationController::class, 'giveajouterDemandeursPresenceJourCollectives']);

        /* Route::get('ajouterDemandeursPresenceJour/{idformation}/{idmodule}/{idlocalite}/{idemargement}', [FormationController::class, 'addajouterDemandeursPresenceJour'])->name('ajout.presence.get');
        Route::put('ajouterDemandeursPresenceJour/{idformation}/{idmodule}/{idlocalite}/{idemargement}', [FormationController::class, 'giveajouterDemandeursPresenceJour']); */

        Route::get(
            'ajouterDemandeursPresenceJour/{idformation}/{idmodule}/{idlocalite}/{idemargement}',
            [FormationController::class, 'addajouterDemandeursPresenceJour']
        )->name('ajout.presence.get');

        Route::put(
            'ajouterDemandeursPresenceJour/{idformation}/{idmodule}/{idlocalite}/{idemargement}',
            [FormationController::class, 'giveajouterDemandeursPresenceJour']
        );

        Route::get('formationoperateurs/{idformation}/{idmodule}/{idlocalite}', [FormationController::class, 'addformationoperateurs']);
        Route::put('formationoperateurs/{idformation}/{idmodule}/{idlocalite}', [FormationController::class, 'giveformationoperateurs']);

        Route::get('formationcollectiveoperateurs/{idformation}/{idcollectivemodule}/{idlocalite}', [FormationController::class, 'addformationcollectiveoperateurs']);
        Route::put('formationcollectiveoperateurs/{idformation}/{idcollectivemodule}/{idlocalite}', [FormationController::class, 'giveformationcollectiveoperateurs']);

        Route::get('formationmodules/{idformation}/{idlocalite}', [FormationController::class, 'addformationmodules']);
        Route::put('formationmodules/{idformation}', [FormationController::class, 'giveformationmodules']);

        Route::get('formationcollectivemodules/{idformation}/{idlocalite}', [FormationController::class, 'addformationcollectivemodules']);
        Route::put('formationcollectivemodules/{idformation}', [FormationController::class, 'giveformationcollectivemodules']);

        Route::get('formationingenieurs/{idformation}', [FormationController::class, 'addformationingenieurs']);
        Route::put('formationingenieurs/{idformation}', [FormationController::class, 'giveformationingenieurs']);

        Route::get('collectiveingenieurs/{id}', [CollectiveController::class, 'addcollectiveingenieurs'])->name('addcollectiveingenieurs');
        Route::get('collective/{id}/fiche', [CollectiveController::class, 'fiche'])->name('collective.fiche');
        Route::get('collective/{id}/liste', [CollectiveController::class, 'liste'])->name('collective.liste');
        Route::put('collectiveingenieurs/{id}', [CollectiveController::class, 'givecollectiveingenieurs'])->name('givecollectiveingenieurs');

        Route::get('formationcollectives/{idformation}/{idlocalite}', [FormationController::class, 'addformationcollectives']);
        Route::put('formationcollectives/{idformation}', [FormationController::class, 'giveformationcollectives'])->name('formationcollectives');
        Route::put('retirermoduleformation/{id}', [FormationController::class, 'retirermoduleformation'])->name('retirermoduleformation');

        Route::get('moduleformationcollectives/{idformation}/{idlocalite}', [FormationController::class, 'addmoduleformationcollectives']);
        Route::put('moduleformationcollectives/{idformation}', [FormationController::class, 'givemoduleformationcollectives']);

        Route::get('moduleformations/{idformation}/{idlocalite}', [FormationController::class, 'addmoduleformations']);
        Route::get(
            'collectivedemande/{idformation}/{idlocalite}',
            [FormationController::class, 'addcollectiveDeamande']
        )->name('collectivedemande');

        Route::get(
            'collectivemoduleformations/{idformation}/{idlocalite}/{idcollective}',
            [FormationController::class, 'addcollectivemoduleformations']
        )->name('collectivemoduleformations');

        Route::get('collectiveformations/{idformation}/{idlocalite}', [FormationController::class, 'addcollectiveformations']);
        Route::put('collectiveformations/{idformation}/{idlocalite}', [FormationController::class, 'givecollectiveformations']);

        Route::put('indisponibles/{idformation}', [FormationController::class, 'giveindisponibles'])->name('giveindisponibles');
        Route::put('disponibles/{id}', [FormationController::class, 'givedisponibles'])->name('givedisponibles');
        Route::put('collectiveindisponibles/{idformation}', [FormationController::class, 'givecollectiveindisponibles']);

        Route::put('remiseAttestations/{idformation}', [FormationController::class, 'giveremiseAttestations']);

        Route::post('/addIndividuelle', [IndividuelleController::class, 'addIndividuelle'])->name('addIndividuelle');
        Route::post('/addCollective', [CollectiveController::class, 'addCollective'])->name('addCollective');

        Route::get('/showIndividuelle/{id}', [DemandeurController::class, 'showIndividuelle'])->name('showIndividuelle');
        Route::get('/showCollective/{id}', [DemandeurController::class, 'showCollective'])->name('showCollective');

        Route::get('/demandesIndividuelles', [IndividuelleController::class, 'demandesIndividuelle'])->name('demandesIndividuelle');
        Route::get('/demandesProjet', [IndividuelleController::class, 'demandesProjet'])->name('demandesProjet');
        Route::post('/showIndividuelleProjet', [IndividuelleController::class, 'showIndividuelleProjet'])->name('showIndividuelleProjet');

        Route::get('/projetsIndividuelle/{uuid}', [ProjetController::class, 'projetsIndividuelle'])->name('projetsIndividuelle');
        Route::put('/ouvrirProjet/{id}', [ProjetController::class, 'ouvrirProjet'])->name('ouvrirProjet');
        Route::put('/fermerProjet/{id}', [ProjetController::class, 'fermerProjet'])->name('fermerProjet');

        Route::get('/individuelles/suivi-formulaire', [IndividuelleController::class, 'formulaireSuivi'])
            ->name('individuelles.suivi.formulaire');

        Route::post('/individuelles/suivi/store', [IndividuelleController::class, 'storeSuivi'])
            ->name('individuelles.suivi.store');

        Route::get(
            '/individuelles/suivi/formulaire/{id}',
            [IndividuelleController::class, 'formulaire']
        )->name('individuelles.suivi.formulaire');

        Route::get(
            '/individuelles/suivi/modules',
            [IndividuelleController::class, 'modulesFormes']
        )->name('individuelles.suivi.modules');

        Route::post('/addModule', [ModuleController::class, 'addModule'])->name('addModule');

        Route::post('/addDomaine', [DomaineController::class, 'addDomaine'])->name('addDomaine');

        Route::post('/addcollectiveModule', [CollectivemoduleController::class, 'addcollectiveModule'])->name('addcollectiveModule');

        Route::get('/demandesCollectives', [CollectiveController::class, 'demandesCollective'])->name('demandesCollective');

        Route::get('/mesformations', [IndividuelleController::class, 'mesformations'])->name('mesformations');
        Route::get('/nouvellesformations', [IndividuelleController::class, 'nouvellesformations'])->name('nouvellesformations');
        Route::get('/mescourriers', [ArriveController::class, 'mescourriers'])->name('mescourriers');
        Route::get('/courriers-direction', [CourrierController::class, 'courriersDirection'])
            ->name('courriers.direction');
        Route::get('/arrives-direction', [ArriveController::class, 'arrivesDirection'])
            ->name('arrives.direction');
        Route::get('/departs-direction', [DepartController::class, 'departsDirection'])
            ->name('departs.direction');
        Route::get('/internes-direction', [InterneController::class, 'internesDirection'])
            ->name('internes.direction');
        Route::get('/arrives-showdirection/{idcourrier}/{iddirection}', [ArriveController::class, 'showArriveDirection'])
            ->name('arrives.showdirection');

        Route::post(
            '/arrives/{arrive}/employees/attach-multiple',
            [ArriveController::class, 'attachMultipleEmployees']
        )->name('arrives.attachMultipleEmployees');

        Route::get(
            '/parc-chauffeurs/{chauffeur}/missions/pdf',
            [ParcChauffeurController::class, 'missionsPdf']
        )->name('parc-chauffeurs.missions.pdf');

        Route::get(
            '/parc-chauffeurs/{chauffeur}/missions/excel',
            [ParcChauffeurController::class, 'missionsExcel']
        )->name('parc-chauffeurs.missions.excel');

        Route::get('/ingenieurformations', [UserController::class, 'ingenieurformations'])->name('ingenieurformations');

        Route::post('/autocomplete/fetch', [OperateurController::class, 'fetch'])->name('autocomplete.fetch');
        Route::post('/conventions/fetch', [ConventionController::class, 'fetch'])->name('conventions.fetch');
        Route::post('/autocomplete/fetchModuleOperateur', [OperateurController::class, 'fetchModuleOperateur'])->name('autocomplete.fetchModuleOperateur');

        Route::post('/formationTerminer', [FormationController::class, 'formationTerminer'])->name('formationTerminer');

        Route::post('/formationcollectiveTerminer', [FormationController::class, 'formationcollectiveTerminer'])->name('formationcollectiveTerminer');

        Route::put('notedemandeurs/{idformation}', [FormationController::class, 'givenotedemandeurs']);
        Route::put('notedemandeurscollectives/{idformation}', [FormationController::class, 'givenotedemandeursCollective']);

        Route::patch('/updateObservations', [FormationController::class, 'updateObservations'])->name('individuelles.updateObservations');
        Route::post('/noteformationindividuellestore/{id}', [FormationController::class, 'noteformationindividuellestore'])->name('noteformationindividuellestore');
        Route::post('/noteformationcollectivestore/{id}', [FormationController::class, 'noteformationcollectivestore'])->name('noteformationcollectivestore');
        Route::patch('/updateAgentSuivi', [FormationController::class, 'updateAgentSuivi'])->name('formations.updateAgentSuivi');
        Route::patch('/updateMembresJury', [FormationController::class, 'updateMembresJury'])->name('formations.updateMembresJury');
        Route::patch('/ajouterJours', [FormationController::class, 'ajouterJours'])->name('formations.ajouterJours');
        Route::patch('/ajouterJoursCol', [FormationController::class, 'ajouterJoursCol'])->name('formations.ajouterJoursCol');
        Route::patch('/updateObservationsCollective', [FormationController::class, 'updateObservationsCollective'])->name('listecollectives.updateObservationsCollective');
        Route::patch('/updateAttestations', [FormationController::class, 'updateAttestations'])->name('individuelles.updateAttestations');
        Route::patch('/updateAttestationsCol', [FormationController::class, 'updateAttestationsCol'])->name('individuelles.updateAttestationsCol');

        Route::post('/addProjet', [ProjetController::class, 'addProjet'])->name('addProjet');

        Route::get('/showLocalites/{id}', [ProjetlocaliteController::class, 'showLocalites'])->name('showLocalites');

        Route::get('/showReference/{uuid}', [OperateurController::class, 'showReference'])->name('showReference');
        Route::get('/showEquipement/{uuid}', [OperateurController::class, 'showEquipement'])->name('showEquipement');
        Route::get('/showFormateur/{uuid}', [OperateurController::class, 'showFormateur'])->name('showFormateur');
        Route::get('/showLocalite/{uuid}', [OperateurController::class, 'showLocalite'])->name('showLocalite');
        Route::get('/showModule/{uuid}', [OperateurController::class, 'showModule'])->name('showModule');

        Route::put('/validateOperateur/{id}', [OperateurController::class, 'validateOperateur'])->name('validateOperateur');
        Route::put('/agreerOperateur/{id}', [OperateurController::class, 'agreerOperateur'])->name('agreerOperateur');
        Route::get('/agrement', [OperateurController::class, 'agrement'])->name('agrement');

        Route::get('/addopCommission/{id}', [CommissionagrementController::class, 'addopCommission'])->name('addopCommission');
        Route::get('/agrements/{id}', [OperateurController::class, 'agrements'])->name('agrements');
        Route::get('/showAgrement/{id}', [OperateurController::class, 'showAgrement'])->name('showAgrement');
        Route::put('/nonRetenu/{id}', [OperateurController::class, 'nonRetenu'])->name('nonRetenu');
        Route::put('/validationAgrement/{id}', [OperateurController::class, 'validationAgrement'])->name('validationAgrement');
        Route::put('/validationFormateur/{id}', [OperateurformateurController::class, 'validationFormateur'])->name('validationFormateur');
        Route::put('/validationEquipement/{id}', [OperateurequipementController::class, 'validationEquipement'])->name('validationEquipement');
        Route::get('/showAgreer/{id}', [CommissionagrementController::class, 'showAgreer'])->name('showAgreer');
        Route::get('/showReserve/{id}', [CommissionagrementController::class, 'showReserve'])->name('showReserve');
        Route::get('/showRejeter/{id}', [CommissionagrementController::class, 'showRejeter'])->name('showRejeter');
        Route::put('/retirerOperateur/{id}', [OperateurController::class, 'retirerOperateur'])->name('retirerOperateur');
        Route::put('/retirerOperateur/{idoperateur}/{idcommission}', [OperateurController::class, 'retirerOperateurCommission'])->name('retirerOperateurCommission');
        Route::put('/projets/{id}/terminer', [ProjetController::class, 'terminer'])->name('terminerProjet');

        Route::get('/devenirOperateurs', [OperateurController::class, 'devenirOperateur'])->name('devenirOperateur');
        Route::get('/mesFormations', [OperateurController::class, 'mesFormations'])->name('mesFormations');
        Route::post('/addOperateur', [OperateurController::class, 'addOperateur'])->name('addOperateur');

        Route::post('/renewOperateur', [OperateurController::class, 'renewOperateur'])->name('renewOperateur');
        Route::post('/renewOperateurNew', [OperateurController::class, 'renewOperateurNew'])->name('renewOperateurNew');

        Route::put('/Validatelistecollective/{id}', [ListecollectiveController::class, 'Validatelistecollective'])->name('Validatelistecollective');

        Route::get('regionsmodule/{idlocalite}', [RegionController::class, 'regionsmodule'])->name('regionsmodule');
        Route::get('regionstatut/{idlocalite}/{statut}', [RegionController::class, 'regionstatut'])->name('regionstatut');

        Route::get('directionAgent/{iddirection}', [DirectionController::class, 'adddirectionAgent']);
        Route::put('directionAgent/{iddirection}', [DirectionController::class, 'givedirectionAgent']);

        Route::get('directionChef/{iddirection}', [DirectionController::class, 'adddirectionChef']);
        Route::put('directionChef/{iddirection}', [DirectionController::class, 'givedirectionChef']);

        Route::post('/retirerEmploye', [DirectionController::class, 'retirerEmploye'])->name('retirerEmploye');

        Route::post('lettreEvaluation', [FormationController::class, 'lettreEvaluation'])->name('lettreEvaluation');
        Route::post('abeEvaluation', [FormationController::class, 'abeEvaluation'])->name('abeEvaluation');
        Route::post('abeEvaluationlettre/{idformation}', [FormationController::class, 'abeEvaluationlettre'])->name('abeEvaluationlettre');
        Route::post('abeEvaluationCol', [FormationController::class, 'abeEvaluationCol'])->name('abeEvaluationCol');
        Route::post('abeEvaluationCollettre/{idformation}', [FormationController::class, 'abeEvaluationCollettre'])->name('abeEvaluationCollettre');

        Route::post('/addCourrierOperateur', [ArriveController::class, 'addCourrierOperateur'])->name('addCourrierOperateur');

        Route::get('individuelles/rapports', [IndividuelleController::class, 'rapports'])->name('individuelles.rapport');
        Route::post('individuelles/rapports', [IndividuelleController::class, 'generateRapport']);

        Route::get('collectives/rapports', [CollectiveController::class, 'rapports'])->name('collectives.rapport');
        Route::post('collectives/rapports', [CollectiveController::class, 'generateRapport']);

        Route::get('arrives/rapports', [ArriveController::class, 'rapports'])->name('arrives.rapport');
        Route::post('arrives/rapports', [ArriveController::class, 'generateRapport']);

        Route::get('departs/rapports', [DepartController::class, 'rapports'])->name('departs.rapport');
        Route::post('departs/rapports', [DepartController::class, 'generateRapport']);

        Route::get('operateurs/rapports', [OperateurController::class, 'rapports'])->name('operateurs.rapport');
        Route::post('operateurs/rapports', [OperateurController::class, 'generateRapport']);

        Route::get('operateurmodules/rapports', [OperateurmoduleController::class, 'rapports'])->name('operateurmodules.rapport');
        Route::post('operateurmodules/rapports', [OperateurmoduleController::class, 'generateRapport']);

        Route::get('operateurs/index', [OperateurController::class, 'index'])->name('operateurs.report');
        Route::post('operateurs/index', [OperateurController::class, 'generateReport']);

        /* Route::get('/operateurs/agreer', [OperateurController::class, 'agreer'])->name('operateurs.agreer');
        Route::get('/operateurs/expirer', [OperateurController::class, 'expirer'])->name('operateurs.expirer'); */

        Route::get('modules/rapports', [ModuleController::class, 'rapports'])->name('modules.rapport');
        Route::post('modules/rapports', [ModuleController::class, 'generateRapport']);

        Route::get('formations/rapports', [FormationController::class, 'rapports'])->name('formations.rapport');
        Route::post('formations/rapports', [FormationController::class, 'generateRapport']);

        Route::get('users/rapports', [UserController::class, 'rapports'])->name('users.rapport');
        Route::post('users/rapports', [UserController::class, 'generateRapport']);

        Route::get('individuelles/index', [IndividuelleController::class, 'index'])->name('individuelles.report');
        Route::post('individuelles/index', [IndividuelleController::class, 'generateReport']);

        Route::get('formations/index', [FormationController::class, 'index'])->name('formations.report');
        Route::post('formations/index', [FormationController::class, 'rechercherOperateur']);

        Route::get('modules/index', [ModuleController::class, 'index'])->name('modules.report');
        Route::post('modules/index', [ModuleController::class, 'generateReport']);

        Route::get('collectives/index', [CollectiveController::class, 'index'])->name('collectives.report');
        Route::post('collectives/index', [CollectiveController::class, 'generateReport']);
        Route::get('listecollectives/index', [ListecollectiveController::class, 'index'])->name('listecollectives.report');
        Route::post('listecollectives/index', [ListecollectiveController::class, 'generateReport']);


        Route::get('formulaires/index', [FormulaireController::class, 'index'])->name('formulaires.report');
        Route::post('formulaires/index', [FormulaireController::class, 'generateReport']);

        Route::get('users/index', [UserController::class, 'index'])->name('users.report');
        Route::post('users/index', [UserController::class, 'generateReport']);

        Route::post('demandeurs/rechercher', [IndividuelleController::class, 'rechercherDemandeur'])->name('demandeurs.report');

        Route::get('arrives/index', [ArriveController::class, 'index'])->name('arrives.report');
        Route::post('arrives/index', [ArriveController::class, 'generateReport']);

        Route::get('departs/index', [DepartController::class, 'index'])->name('departs.report');
        Route::post('departs/index', [DepartController::class, 'generateReport']);

        Route::get('internes/index', [InterneController::class, 'index'])->name('internes.report');
        Route::post('internes/index', [InterneController::class, 'generateReport']);

        Route::get('formes/rapportsformes', [FormationController::class, 'rapportsformes'])->name('formes.rapport');
        Route::post('formes/rapportsformes', [FormationController::class, 'generateRapportFormes']);

        Route::get('formes/formesCollective', [FormationController::class, 'formesCollective'])->name('formesCollective.rapport');
        Route::post('formes/formesCollective', [FormationController::class, 'generateRapportFormesCollective']);

        Route::get('suivi/suiviformes', [FormationController::class, 'suiviformes'])->name('suiviformes.suivi-individuelle');
        Route::get('suivi/suiviformesCol', [FormationController::class, 'suiviformesCol'])->name('suiviformes.suivi-collective');
        Route::post('suivi/suiviformes', [FormationController::class, 'generateSuiviFormes']);

        Route::put('suivreformes/{id}', [FormationController::class, 'SuivreFormes'])->name('SuivreFormes');
        Route::post('formesuivi', [FormationController::class, 'FormeSuivi'])->name('FormeSuivi');
        Route::put('nepasSuivre/{id}', [FormationController::class, 'nepasSuivre'])->name('nepasSuivre');
        Route::put('suivreTous/{id}', [FormationController::class, 'suivreTous'])->name('suivreTous');

        Route::put('suivreformesCol/{id}', [FormationController::class, 'SuivreFormesCol'])->name('SuivreFormesCol');
        Route::post('formeColsuivi', [FormationController::class, 'FormeColSuivi'])->name('FormeColSuivi');
        Route::put('nepasSuivreCol/{id}', [FormationController::class, 'nepasSuivreCol'])->name('nepasSuivreCol');
        Route::put('suivretousCol/{id}', [FormationController::class, 'suivretousCol'])->name('suivretousCol');

        Route::get('regions/rapports', [RegionController::class, 'rapports'])->name('regions.rapports');
        Route::post('regions/rapports', [RegionController::class, 'generateRapport']);

        Route::put('/validerModuleCollective', [CollectivemoduleController::class, 'validerModuleCollective'])->name('validerModuleCollective');
        Route::put('/rejeterModuleCollective', [CollectivemoduleController::class, 'rejeterModuleCollective'])->name('rejeterModuleCollective');
        Route::put('/supprimerModuleCollective', [CollectivemoduleController::class, 'supprimerModuleCollective'])->name('supprimerModuleCollective');

        Route::post('/individuellesStore', [IndividuelleController::class, 'individuellesStore'])->name('individuellesStore');

        Route::get('/showprojetProgramme', [ProjetController::class, 'showprojetProgramme'])->name('showprojetProgramme');

        Route::get('formations/reports', [FormationController::class, 'reports'])->name('formations.reports');
        Route::post('formations/reports', [FormationController::class, 'generateReport']);

        Route::post('formations/reports-admis', [FormationController::class, 'reportAdmis'])
    ->name('formations.reports.admis');

        Route::put('fileDestroy', [FileController::class, 'fileDestroy'])->name('fileDestroy');
        Route::put('fileValidate', [FileController::class, 'fileValidate'])->name('fileValidate');
        Route::put('fileInvalide', [FileController::class, 'fileInvalide'])->name('fileInvalide');
        Route::get('projetsBeneficiaire/{uuid}', [ProjetController::class, 'projetsBeneficiaire'])->name('projetsBeneficiaire');
        Route::get('showConventions', [FormationController::class, 'showConventions'])->name('showConventions');
        Route::get('showAttestations', [FormationController::class, 'showAttestations'])->name('showAttestations');
        Route::get('showMasculin', [IndividuelleController::class, 'showMasculin'])->name('showMasculin');
        Route::get('showFeminin', [IndividuelleController::class, 'showFeminin'])->name('showFeminin');

        Route::get('/postes/create', [PosteController::class, 'create'])->name('postes.create');
        Route::post('/postes', [PosteController::class, 'store'])->name('postes.store');
        Route::get('/postes/{poste}', [PosteController::class, 'show'])->name('postes.show');

        Route::put('/alaunes', [UneController::class, 'alaUne'])->name('alaunes');
        Route::put('/suprimeralaunes', [UneController::class, 'suprimeralaUne'])->name('suprimeralaunes');
        Route::put('/foireauxquestions', [ContactController::class, 'foireauxQuestions'])->name('foireauxquestions');
        Route::put('/uneContacts', [ContactController::class, 'uneContacts'])->name('uneContacts');

        Route::put('observations/{id}', [OperateurController::class, 'observations'])->name('observations');

        Route::post('ficheSynthese', [OperateurController::class, 'ficheSynthese'])->name('ficheSynthese');
        Route::post('ficheSyntheseOperateur', [OperateurController::class, 'ficheSyntheseOperateur'])->name('ficheSyntheseOperateur');

        Route::post('lettreAgrement', [OperateurController::class, 'lettreAgrement'])->name('lettreAgrement');
        Route::post('lettreOperateur', [OperateurController::class, 'lettreOperateur'])->name('lettreOperateur');

        Route::get('arrivesop', [ArriveController::class, 'arrivesop'])->name('arrivesop');

        Route::patch('/operateurs/{id}', [OperateurController::class, 'updated'])->name('operateurs.updated');

        Route::put('/agreerAllModuleOperateur/{id}', [OperateurController::class, 'agreerAllModuleOperateur'])->name('agreerAllModuleOperateur');
        Route::put('/resetuserPassword/{uuid}', [UserController::class, 'resetuserPassword'])->name('resetuserPassword');

        Route::get('backup', [UserController::class, 'backup'])->name('backup');

        Route::get('/projetmodules/statut/{module}/{statut}/{projetmoduleid}', [ProjetController::class, 'filtrerParStatut'])
            ->name('projetmodules.parStatut');

        Route::get('/projets/statut/{statut}/{projetid}', [ProjetController::class, 'filtrerProjetParStatut'])
            ->name('projets.parStatut');

        /* Route::get('/prisenchargestatutregion/{statut}/{region}', [FormulaireController::class, 'filtrerPrisenchargeParStatut'])
            ->name('prisencharge.parStatut'); */
            // Bouton 1 : "Voir plus" (statut + région + année)
Route::get('/prisenchargestatutregion/{statut}/{region}/{annee_scolaire}', [FormulaireController::class, 'filtrerPrisenchargeParStatut'])
    ->where(['statut' => '[^/]+', 'region' => '[^/]+', 'annee_scolaire' => '[^/]+'])
    ->name('prisencharge.parStatut');

       /*  Route::get('/prisenchargestatutregiondiplome/{statut}/{region}/{diplome}', [FormulaireController::class, 'filtrerPrisenchargeParStatutDiplome'])
            ->name('prisencharge.parStatut.diplome'); */
            Route::get('/prisenchargestatutregiondiplome/{statut}/{region}/{annee}/{diplome}', [FormulaireController::class, 'filtrerPrisenchargeParStatutDiplome'])
    ->where(['statut' => '[^/]+', 'region' => '[^/]+', 'annee' => '[^/]+', 'diplome' => '.+'])
    ->name('prisencharge.parStatut.diplome');

        Route::get('formulaires/annee/{annee}', [FormulaireController::class, 'showAnnee'])
            ->where('annee', '[^/]+')
            ->name('formulaires.annee');

        Route::get('/projets/{statut}/{module}/{region}/{projetid}/{projetmoduleid}', [ProjetController::class, 'filtrerProjetParStatutEtRegion'])
            ->name('projets.parStatutEtRegion');

        Route::get('/projetlocalites/statut/{statut}/{projetlocaliteid}/{typelocalite}/{localite}', [ProjetController::class, 'filtrerProjetLocaliteParStatut'])
            ->name('projetlocalites.parStatut');

        Route::put('/individuelles/{id}/note', [IndividuelleController::class, 'updateNote'])->name('individuelles.update-note');

        Route::post('listeSelectionnes', [ProjetController::class, 'listeSelectionnes'])->name('listeSelectionnes');
        Route::post('listeAttente', [ProjetController::class, 'listeAttente'])->name('listeAttente');

        Route::post('listeSelectionnesregion', [ProjetController::class, 'listeSelectionnesregion'])->name('listeSelectionnesregion');
        Route::post('listeAttenteregion', [ProjetController::class, 'listeAttenteregion'])->name('listeAttenteregion');

        Route::get('/operateur/{statut}', [OperateurController::class, 'filtrerOperateurParStatut'])
            ->name('operateurs.parStatut');
        /*
        Route::get('/operateurscommission/{statut}/{commission}', [OperateurController::class, 'filtrerOperateurParStatutCommission'])
            ->name('operateurs.parStatutCommission'); */

        Route::get(
            '/operateurscommission/{statut}/{commission}/{region?}',
            [OperateurController::class, 'filtrerOperateurParStatutCommission']
        )->name('operateurs.parStatutCommission');

        Route::get(
            '/operateurscommission/{statut}/{commission}/pdf',
            [OperateurController::class, 'exporterOperateursPDF']
        )
            ->name('operateurs.parStatutCommission.pdf');

        Route::get(
            '/lettreagrement/{statut}/{commission}/pdf',
            [OperateurController::class, 'exporterlettreagrementPDF']
        )
            ->name('operateurs.lettreagrement.pdf');

        Route::get(
            '/generer-contrat-lettre/{statut}',
            [FormulaireController::class, 'exportercontratlettrePDF']
        )
            ->name('generer-contrat-lettre.pdf');

        Route::get(
            '/generer-lalettre/{id}',
            [FormulaireController::class, 'exporterlalettrePDF']
        )
            ->name('generer-lalettre.pdf');

        Route::get(
            '/generer-lecontrat/{id}',
            [FormulaireController::class, 'exporterlecontratPDF']
        )
            ->name('generer-lecontrat.pdf');

        Route::get(
            '/operateurs/{statut}/{commission}/export-excel',
            [OperateurController::class, 'exporterOperateursExcel']
        )->name('operateurs.parStatutCommission.excel');


        Route::get(
            '/prisencharge/export-excel/{statut}/{region}',
            [FormulaireController::class, 'exporterPrisenchargeExcel']
        )->name('prisencharge.excel');

        Route::get(
            '/prisenchargeExcel/export-excel/{statut}/{annee_scolaire}',
            [FormulaireController::class, 'PrisenchargeExcel']
        )->name('prisenchargeExcel');

        Route::get(
            '/projetExcel/export-excel/{module}/{statut}',
            [ProjetController::class, 'ProjetExcel']
        )->name('projetExcel');

        /*         Route::get(
            '/individuelles/export-excel/{statut}',
            [IndividuelleController::class, 'exportExcel']
        )->name('individuelles.exportExcel'); */

        Route::get(
            '/individuelles/{annee}/{region}/export-excel/{statut?}',
            [IndividuelleController::class, 'exportExcel']
        )->name('individuelles.exportExcel');


        Route::get(
            '/exporter-liste-admis/{id}',
            [FormationController::class, 'exporterlisteAdmisPDF']
        )
            ->name('exporter-liste-admis.pdf');

        Route::get(
            '/exporter-liste-admis-col/{id}',
            [FormationController::class, 'exporterlisteAdmisPDFCol']
        )
            ->name('exporter-liste-admis-col.pdf');

        Route::get('/individuelles/annee/{annee}', [IndividuelleController::class, 'parAnnee'])
            ->name('individuelles.parAnnee');

        Route::get('/formations/annee/{annee}', [FormationController::class, 'parAnnee'])
            ->name('formations.parAnnee');

        Route::get('/attestations/annee/{annee}', [FormationController::class, 'attestationsParAnnee'])
            ->name('attestations.attestationsParAnnee');

        Route::get('/individuelles/{annee}/region/{region}', [IndividuelleController::class, 'parAnneeRegion'])
            ->name('individuelles.parAnneeRegion');

        Route::get('/formations/{annee}/region/{region}', [FormationController::class, 'parAnneeRegion'])
            ->name('formations.parAnneeRegion');

        Route::get('/attestations/{annee}/region/{region}', [FormationController::class, 'attestationsParAnneeRegion'])
            ->name('attestations.attestationsParAnneeRegion');

        Route::get('/collectives/annee/{annee}', [CollectiveController::class, 'parAnnee'])
            ->name('collectives.parAnnee');

        Route::get('/arrives/annee/{annee}', [ArriveController::class, 'parAnnee'])
            ->name('arrives.parAnnee');
        Route::get('/operateurs/annee/{annee}', [OperateurController::class, 'parAnnee'])
            ->name('operateurs.parAnnee');

        Route::get('/operateurs/annee/{annee}/statut/{statut}/{region?}', [OperateurController::class, 'parAnneeEtStatut'])
            ->name('operateurs.parAnneeEtStatut');

        Route::get('/collectives/{annee}/region/{region}', [CollectiveController::class, 'parAnneeRegion'])
            ->name('collectives.parAnneeRegion');

        Route::get('/commissionagrements/{statut}/{commissionagrement}/export-pv', [CommissionagrementController::class, 'exportPV'])
            ->name('commissionagrements.exportPV');

        Route::get('/operateur/{statut}/{categorie}', [OperateurController::class, 'filtrerOperateurParStatutCategorie'])
            ->name('operateurs.parStatutCategorie');

        Route::get('/operateurs/statut/{calid}', [OperateurController::class, 'filtrerOperateurParCAL'])
            ->name('operateurs.filtrerOperateurParCAL');

        Route::get('/operateurs/statut/{calid}/{region}', [OperateurController::class, 'filtrerOperateurParCALRegion'])
            ->name('operateurs.filtrerOperateurParCALRegion');

        Route::get(
            '/individuelles/export/annee/{annee}',
            [IndividuelleController::class, 'exportParAnnee']
        )->name('individuelles.exportParAnnee');

        /* Route::get('demandesdg', [IndividuelleController::class, 'demandesdg'])->name('demandesdg');
        Route::get('demandesth', [IndividuelleController::class, 'demandesth'])->name('demandesth');
        Route::get('demandeszig', [IndividuelleController::class, 'demandeszig'])->name('demandeszig');
        Route::get('demandeskd', [IndividuelleController::class, 'demandeskd'])->name('demandeskd');
        Route::get('demandeskl', [IndividuelleController::class, 'demandeskl'])->name('demandeskl');
        Route::get('demandessl', [IndividuelleController::class, 'demandessl'])->name('demandessl');
        Route::get('demandeskg', [IndividuelleController::class, 'demandeskg'])->name('demandeskg');
        Route::get('demandesmt', [IndividuelleController::class, 'demandesmt'])->name('demandesmt');
        Route::get('demandesdl', [IndividuelleController::class, 'demandesdl'])->name('demandesdl'); */

        Route::post('/send-training-start-email/{trainingId}', [FormationController::class, 'sendTrainingStartEmail'])->name('send-training-start-email');

        Route::put('/confirmer/{id}', [IndividuelleController::class, 'confirmer'])->name('confirmer');
        Route::put('/decliner/{id}', [IndividuelleController::class, 'decliner'])->name('decliner');
        Route::get('/jurycommissionagrements/{id}', [CommissionagrementController::class, 'jury'])->name('jurycommissionagrements.jury');
        Route::patch('/addMembreJury/{id}', [CommissionagrementController::class, 'addMembreJury'])->name('addMembreJury');

        Route::get('/users/actifs', [UserController::class, 'actifs'])->name('users.actifs');
        Route::get('/users/inactifs', [UserController::class, 'inactifs'])->name('users.inactifs');
        Route::get('/users/corbeille', [UserController::class, 'corbeille'])->name('users.corbeille');
        Route::get('/individuelles/corbeille', [IndividuelleController::class, 'corbeille'])->name('individuelles.corbeille');
        Route::get('/ingenieurs/corbeille', [IngenieurController::class, 'corbeille'])->name('ingenieurs.corbeille');
        Route::put('/ingenieurs/restored/{id}', [IngenieurController::class, 'restored'])
            ->name('ingenieurs.restored');
        Route::get('/collectives/corbeille', [CollectiveController::class, 'corbeille'])->name('collectives.corbeille');
        Route::get('/modules/corbeille', [ModuleController::class, 'corbeille'])->name('modules.corbeille');
        Route::get('/operateurs/corbeille', [OperateurController::class, 'corbeille'])->name('operateurs.corbeille');
        Route::get('/users/restored', [UserController::class, 'restored'])->name('users.restored');
        Route::get('/users/online', [UserController::class, 'showOnlineUsers'])->name('users.online');
        Route::get('/users/demandeurs', [UserController::class, 'demandeursIndividuel'])->name('demandeurs.individuel');
        Route::get('/users/individuelle_collective', [UserController::class, 'individuelleCollective'])->name('users.individuelle_collective');
        /* Route::get('/demandeurs/{uuid}', [UserController::class, 'showDemandeur'])->name('demandeurs.show'); */
        Route::get('/demandeurs/{uuid}', [UserController::class, 'showDemandeur'])->name('demandeursshow');

        Route::delete('/profile/image', [ProfileController::class, 'destroyImage'])->name('profile.image.destroy');

        Route::post('/collectives/fetch', [CollectiveController::class, 'fetch'])->name('collectives.fetch');
        Route::get('/get-objet-by-numero', [CollectiveController::class, 'getObjetByNumero'])->name('getObjetByNumero');

        Route::post('/import-arrives', [ImportController::class, 'importArrives'])->name('import.arrives');
        Route::get('/import-arrives', [ImportController::class, 'importA'])->name('importA');

        Route::post('/import-operateurs', [ImportController::class, 'importOperateurs'])->name('import.operateurs');
        Route::get('/import-operateurs', [ImportController::class, 'importO'])->name('importO');

        Route::get('/regiondemandeurs/{id}', [RegionController::class, 'demandeur'])->name('regiondemandeurs.show');

        Route::put('validationIndividuelles/{uuid}', [IndividuelleController::class, 'validationIndividuelle'])->name('validationIndividuelles');

        Route::get('/formations/type/{libelle}', [FormationController::class, 'parType'])
            ->name('formations.parType')
            ->where('libelle', 'individuelle|collective');
        /* Pour visualiser la page d'erreur */
        /* Route::get('/errors/restored', [UserController::class, 'errors'])->name('users.errors'); */
        Route::post('/listecollectives/{id}/changer-module', [CollectivemoduleController::class, 'changerModule'])->name('listecollectives.changerModule');
        Route::post('/demandeurformationindividuelle/{id}/changer-formation', [FormationController::class, 'changerFormation'])->name('demandeurformationindividuelle.changerFormation');
        Route::post('/attestations/{id}/check', [FormationController::class, 'checkAttestation'])->name('attestations.check');
        Route::delete('/users/force-delete/{uuid}', [UserController::class, 'forceDelete'])->name('users.forceDelete');
        Route::delete('/ingenieurs/force-delete/{id}', [IngenieurController::class, 'forceDelete'])->name('ingenieurs.forceDelete');
        Route::put('/users/restore/{uuid}', [UserController::class, 'restore'])->name('users.restore');

        Route::delete('/operateurs/force-delete/{uuid}', [OperateurController::class, 'forceDelete'])->name('operateurs.forceDelete');
        Route::put('/operateurs/restore/{uuid}', [OperateurController::class, 'restore'])->name('operateurs.restore');

        Route::delete('/individuelles/force-delete/{uuid}', [IndividuelleController::class, 'forceDelete'])->name('individuelles.forceDelete');
        Route::put('/individuelles/restore/{uuid}', [IndividuelleController::class, 'restore'])->name('individuelles.restore');

        Route::delete('/collectives/force-delete/{uuid}', [CollectiveController::class, 'forceDelete'])->name('collectives.forceDelete');
        Route::put('/collectives/restore/{uuid}', [CollectiveController::class, 'restore'])->name('collectives.restore');

        Route::get('/demande-paiement/{lettrevaluation}/telecharger', [LettrevaluationController::class, 'telechargerDemandePaiement'])
            ->name('demandePaiement.telecharger');

        Route::get('/attestation_participation/{formation}/{individuelle}/telecharger', [AttestationController::class, 'telechargerAttestationParticipation'])
            ->name('attestationParticipation.telecharger');

        Route::get('/attestation_participation_collective/{formation}/{listecollective}/telecharger', [AttestationController::class, 'telechargerAttestationParticipationCollective'])
            ->name('attestationParticipationCollective.telecharger');

        Route::get('/attestation/{formation}/telecharger', [AttestationController::class, 'attestation'])
            ->name('attestation.telecharger');

        Route::get('/attestations/{formation}/telecharger', [AttestationController::class, 'attestations'])
            ->name('attestations.telecharger');

        Route::get('/attestation_reussite/{formation}/{individuelle}/telecharger', [AttestationController::class, 'telechargerAttestationReussite'])
            ->name('attestationReussite.telecharger');

        /* Route::get('/attestation_reussite_boucle/{formation}/{individuelle}/telecharger', [AttestationController::class, 'telechargerAttestationReussiteBoucle'])
            ->name('attestationReussiteBoucle.telecharger'); */

        Route::get(
            'formations/{formationId}/attestations-reussite/toutes',
            [AttestationController::class, 'telechargerToutesAttestationsReussite']
        )->name('formations.attestations.reussite.toutes');

        Route::get('/attestation_reussite_collective/{formation}/{listecollective}/telecharger', [AttestationController::class, 'telechargerAttestationReussiteCollective'])
            ->name('attestationReussiteCollective.telecharger');

        /* Route::get('/attestation_reussite_collective_boucle/{formation}/telecharger', [AttestationController::class, 'telechargerAttestationReussiteCollectiveBoucle'])
            ->name('attestationReussiteCollectiveBoucle.telecharger'); */

        Route::get(
            'formations/{formationId}/attestations-reussite-collective/toutes',
            [AttestationController::class, 'telechargerToutesAttestationsReussiteCollective']
        )->name('formations.attestations.reussite.collectives.toutes');

        Route::get(
            'formations/{formationId}/attestations/lancer',
            [AttestationController::class, 'lancerGenerationAttestations']
        )
            ->name('formations.attestations.lancer');

        Route::get(
            'formations/{formationId}/attestations/telecharger',
            [AttestationController::class, 'telechargerAttestationsGenerees']
        )
            ->name('formations.attestations.telecharger');

        Route::post(
            'formations/{formationId}/attestations/annuler',
            [AttestationController::class, 'annulerGenerationAttestations']
        )->name('formations.attestations.annuler');

        Route::get('/lettre-mission/{lettrevaluation}/telecharger', [LettrevaluationController::class, 'telechargerlettreMission'])
            ->name('lettreMission.telecharger');

        Route::get('/formations/{formation}/evaluations/edit', [FormationController::class, 'editEvaluationForm'])->name('formations.evaluations.edit');
        Route::post('/formations/{formation}/evaluations/update', [FormationController::class, 'updateEvaluationForm'])->name('formations.evaluations.update');

        Route::get('/formations/{formation}/lettres/download', [FormationController::class, 'downloadLettre'])
            ->name('formations.evaluations.download');

        Route::get('/formations/{formation}/paiement/download', [FormationController::class, 'downloadDemandePaiement'])
            ->name('formations.paiement.download');

        Route::post('/operateur/{uuid}/certifier', [OperateurController::class, 'certifierOperateur'])
            ->name('certifierOperateur');

        Route::post('/operateurs/{uuid}/certification', [OperateurController::class, 'certificationOperateur'])
            ->name('certificationOperateur');

        Route::get('/export-ficheSynthese-all/{commissionagrement}', [OperateurController::class, 'exportficheSyntheseAll'])
            ->name('export.ficheSynthese.all');

        Route::get('/export-ficheSynthese-all-region/{commissionagrement}/{region}', [OperateurController::class, 'exportficheSyntheseAllRegion'])
            ->name('export.ficheSynthese.allregion');

        Route::get('/export-ficheSynthese/{commissionagrement}', [OperateurController::class, 'exportficheSynthese'])
            ->name('export.ficheSynthese');

        Route::get('/export-ficheSynthese-region/{commissionagrement}/{region}', [OperateurController::class, 'exportficheSyntheseRegion'])
            ->name('export.ficheSynthese.region');

        Route::get('/export-operateurs/{commissionagrement}', [OperateurController::class, 'exportAvecScans'])
            ->name('export.operateurs');

        Route::get('/export-operateurs-all/{commissionagrement}', [OperateurController::class, 'exportAvecScansAll'])
            ->name('export.operateurs.all');

        Route::delete(
            '/operateurs/{operateur}/commissions/{commission}',
            [OperateurController::class, 'detachCommission']
        )->name('operateurs.detachCommission');

        // routes/web.php

        Route::post('/formations/{formation}/notify-start', [FormationStartController::class, 'send'])
            ->name('formations.notifyStart');

        Route::post('/courriers/{courrier}/notify-send', [CourrierController::class, 'send'])
            ->name('courriers.notifySend');

        /* Route::get('/inscriptioncontacts/{id}/details', [InscriptionContactController::class, 'showAjax'])
            ->name('inscriptioncontacts.details');

        Route::put('/inscriptioncontacts/{id}', [InscriptionContactController::class, 'update'])
            ->name('inscriptioncontacts.update'); */

        /* Route::get('/formulaires/{id}', [FormulaireController::class, 'show'])
            ->name('formulaires.show')
            ->middleware('can:formulaire-view'); */


        /* Route::get('/formulairesregion/{region}', [FormulaireController::class, 'showregion'])
            ->name('formulaires.showregion')
            ->middleware('can:formulaire-view'); */

        // Page d'une région pour une année
        Route::get('/formulaires/region/{region}/{annee}', [FormulaireController::class, 'showregion'])
            ->where(['region' => '[^/]+', 'annee_scolaire' => '[^/]+'])
            ->name('formulaires.showregion');

        /* Route::get('/formulairesregiondiplome/{region}/{diplome_vise}', [FormulaireController::class, 'showregiondiplome'])
            ->name('formulaires.showregiondiplome')
            ->middleware('can:formulaire-view'); */

        // Bouton 2 : œil (région + année + diplôme)
        Route::get('/formulaires/region/{region}/{annee}/diplome/{diplome_vise}', [FormulaireController::class, 'showregiondiplome'])
    ->where(['region' => '[^/]+', 'annee' => '[^/]+', 'diplome_vise' => '.+'])
    ->name('formulaires.showregiondiplome')
    ->middleware('can:formulaire-view');

        Route::put('/validation-prisencharge/{id}', [FormulaireController::class, 'validationPriseEnCharge'])
            ->name('formulaires.validationPriseEnCharge')
            ->middleware('can:formulaire-view');

        Route::get('/formulaires/statut/{statut}/{annee_scolaire}', [FormulaireController::class, 'showByStatut'])
            ->name('formulaires.showstatut');

        Route::get('/formulaires/{id}/certificat', [FormulaireController::class, 'editCertificat'])->name('formulaires.certificat.edit');
        Route::put('/formulaires/{id}/certificat', [FormulaireController::class, 'updateCertificat'])->name('formulaires.certificat.update');

        /* Route::get('parc-missions/{mission}/employees/edit', [ParcMissionController::class, 'editEmployees'])->name('parc-missions.employees.edit');
        Route::put('parc-missions/{mission}/employees', [ParcMissionController::class, 'updateEmployees'])->name('parc-missions.employees.update'); */

        Route::get('parc-missions/{mission}/vehicules/edit', [ParcMissionController::class, 'editVehicules'])->name('parc-missions.vehicules.edit');
        Route::put('parc-missions/{mission}/vehicules', [ParcMissionController::class, 'updateVehicules'])->name('parc-missions.vehicules.update');

        /* Route::get('parc-missions/{mission}/chauffeurs/edit', [ParcMissionController::class, 'editChauffeurs'])->name('parc-missions.chauffeurs.edit');
        Route::put('parc-missions/{mission}/chauffeurs', [ParcMissionController::class, 'updateChauffeurs'])->name('parc-missions.chauffeurs.update'); */

        Route::get('parc-missions/{mission}/personnel/edit', [ParcMissionController::class, 'editPersonnel'])->name('parc-missions.personnel.edit');
        Route::put(
            '/parc-missions/{mission}/personnel',
            [ParcMissionController::class, 'updatePersonnel']
        )->name('parc-missions.personnel.update');

        Route::get('/chauffeurs/{chauffeur}/missions', [ParcChauffeurController::class, 'showMissions'])
            ->name('chauffeurs.missions.show');

        Route::get('/vehicules/{vehicule}/missions', [ParcVehiculeController::class, 'showMissions'])
            ->name('vehicules.missions.show');

        // Génération du PDF pour une mission
        Route::get('parc-missions/{mission}/pdf', [ParcMissionController::class, 'ordreMission'])
            ->name('parc-missions.pdf');

        /* // Filtrer par statut
        Route::get('/statut/{statut}', [ParcMissionController::class, 'index'])
            ->name('parc-missions.statut');

        // Filtrer par année
        Route::get('/annee/{annee}', [ParcMissionController::class, 'index'])
            ->name('parc-missions.index'); */

        // Route unique
        Route::get('/parc-missions', [ParcMissionController::class, 'index'])->name('parc-missions.index');
        Route::get('/parc-vehicules', [ParcVehiculeController::class, 'index'])->name('parc-vehicule.index');
        Route::get('/parc-chauffeurs', [ParcChauffeurController::class, 'index'])->name('parc-chauffeur.index');

        Route::get(
            'ingenieurs/{ingenieur}/formations/{annee}',
            [IngenieurController::class, 'formationsParAnnee']
        )->name('ingenieurs.formations.parAnnee');

        Route::get(
            'ingenieurs/{ingenieur}/formations/region/{region}',
            [IngenieurController::class, 'formationsParRegion']
        )->name('ingenieurs.formations.parRegion');

        Route::get(
            'ingenieurs/{ingenieur}/formations/annee/{annee}/{region?}',
            [IngenieurController::class, 'listeFormationsParAnnee']
        )->name('ingenieurs.formations.listeParAnnee');
        // routes/web.php
        Route::delete('/arrives/{arrive}/employees/{employee}/detach', [ArriveController::class, 'detachEmployee'])
            ->name('arrives.detachEmployee');

        // Mise à jour des opérateurs d’une commission
        Route::put('commisionagrement/{idcommissionagrement}', [CommissionagrementController::class, 'givecommisionagrement'])
            ->name('commisionagrement.give');

        // Détacher un opérateur (DELETE)
        Route::delete('/commisionagrement/{commission}/detach-operateur/{operateur}', [OperateurController::class, 'detachOperateur'])
            ->name('commisionagrement.detachOperateur');
        // web.php
        /* Route::get('/commisionagrement/{commission}/detach-operateur/{operateur}', [OperateurController::class, 'detachOperateur'])->name('commisionagrement.detachOperateur'); */

        Route::get('/choisir-profil', [ProfileController::class, 'choisir'])->name('profil.choisir');
        Route::post('/choisir-profil', [ProfileController::class, 'store'])->name('profil.store');

        Route::get('/operateurs/{operateur}/change-user', [OperateurController::class, 'changeUser'])
            ->name('operateurs.change-user');

        Route::post('/operateurs/{operateur}/change-user', [OperateurController::class, 'updateUser'])
            ->name('operateurs.update-user');

        Route::get('individuelles/scan', [ScanPieceController::class, 'create'])->name('individuelles.scan');
        Route::post('individuelles/scan/lire', [ScanPieceController::class, 'lire'])
            ->middleware('throttle:10,1')->name('individuelles.scan.lire');

        /* Route::get('/pcharge', [FormulaireController::class, 'create'])->name('formulaire.create');
        Route::post('/pcharge', [FormulaireController::class, 'store'])->name('formulaire.store'); */
        /* Route::get('/pcharge', [FormulaireController::class, 'create'])->name('formulaire.create');
        Route::post('/pcharge', [FormulaireController::class, 'store'])->name('formulaire.store');
        Route::get('/pcharge/merci', [FormulaireController::class, 'merci'])->name('formulaire.merci');
        Route::get('/formulaire/confirmation/{formulaire}', [FormulaireController::class, 'confirmation'])
            ->name('formulaire.confirmation'); */

        // API pour recherche AJAX
        //Route::get('/users/search', [UserController::class, 'search'])->name('users.search');

        /* Vues ressouces */
        Route::resource('/users', UserController::class);
        Route::resource('/permissions', PermissionController::class);
        Route::resource('/roles', RoleController::class);
        Route::resource('/courriers', CourrierController::class);
        Route::resource('/arrives', ArriveController::class);
        Route::resource('/departs', DepartController::class);
        Route::resource('/internes', InterneController::class);
        Route::resource('/directions', DirectionController::class);
        Route::resource('/employes', EmployeController::class);
        Route::resource('/regions', RegionController::class);
        Route::resource('/departements', DepartementController::class);
        Route::resource('/arrondissements', ArrondissementController::class);
        Route::resource('/communes', CommuneController::class);
        Route::resource('/categories', CategorieController::class);
        Route::resource('/fonctions', FonctionController::class);
        Route::resource('/lois', LoiController::class);
        Route::resource('/decrets', DecretController::class);
        Route::resource('/procesverbals', ProcesverbalController::class);
        Route::resource('/decisions', DecisionController::class);
        Route::resource('/articles', ArticleController::class);
        Route::resource('/nomminations', NomminationController::class);
        Route::resource('/indemnites', IndemniteController::class);
        Route::resource('/demandeurs', DemandeurController::class);
        Route::resource('/individuelles', IndividuelleController::class);
        Route::resource('/collectives', CollectiveController::class);
        Route::resource('/pcharges', PchargeController::class);
        Route::resource('/validation-individuelles', ValidationIndividuelleController::class);
        Route::resource('/validation-collectives', ValidationcollectiveController::class);
        Route::resource('/validation-formations', ValidationformationController::class);
        Route::resource('/localites', LocaliteController::class);
        Route::resource('/modules', ModuleController::class);
        Route::resource('/formations', FormationController::class);
        Route::resource('/operateurs', OperateurController::class);
        Route::resource('/operateurmodules', OperateurmoduleController::class);
        Route::resource('/projetmodules', ProjetmoduleController::class);
        Route::resource('/validation-operateur-modules', ValidationmoduleController::class);
        Route::resource('/validation-operateur', ValidationoperateurController::class);
        Route::delete(
            '/validation-operateur/{id}/delete-validation',
            [ValidationoperateurController::class, 'deleteValidation']
        )->name('validation-operateur.deleteValidation');
        Route::post(
            '/validation-operateur/{id}/update-validation',
            [ValidationoperateurController::class, 'updateValidation']
        )->name('validation-operateur.updateValidation');
        Route::resource('/collectives', CollectiveController::class);
        Route::resource('/domaines', DomaineController::class);
        Route::resource('/secteurs', SecteurController::class);
        Route::resource('/collectivemodules', CollectivemoduleController::class);
        Route::resource('/listecollectives', ListecollectiveController::class);
        Route::resource('/ingenieurs', IngenieurController::class);
        Route::resource('/projets', ProjetController::class);
        Route::resource('/projetlocalites', ProjetlocaliteController::class);
        Route::resource('/operateureferences', OperateureferenceController::class);
        Route::resource('/operateurequipements', OperateurequipementController::class);
        Route::resource('/operateurformateurs', OperateurformateurController::class);
        Route::resource('/operateurlocalites', OperateurlocaliteController::class);
        Route::resource('/commissionagrements', CommissionagrementController::class);
        Route::resource('/evaluateurs', EvaluateurController::class);
        Route::resource('/onfpevaluateurs', OnfpevaluateurController::class);
        Route::resource('/files', FileController::class);
        Route::resource('/referentiels', ReferentielController::class);
        Route::resource('/conventions', ConventionController::class);
        Route::resource('/postes', PosteController::class);
        Route::resource('/unes', UneController::class);
        Route::resource('/antennes', AntenneController::class);
        Route::resource('/emargements', EmargementController::class);
        Route::resource('/emargementcollectives', EmargementcollectiveController::class);
        Route::resource('/feuillepresences', FeuillepresenceController::class);
        Route::resource('/feuillepresencecollectives', FeuillepresencecollectiveController::class);
        Route::resource('/commissionmembres', CommissionmembreController::class);
        Route::resource('/lettrevaluations', LettrevaluationController::class);
        Route::resource('/operateurcategories', OperateurcategorieController::class);
        Route::resource('/inscriptioncontacts', InscriptioncontactController::class);
        Route::resource('/formulaires', FormulaireController::class);

        Route::resource('parc-vehicules', ParcVehiculeController::class);
        Route::resource('parc-chauffeurs', ParcChauffeurController::class);
        Route::resource('parc-missions', ParcMissionController::class);
        Route::resource('parc-depenses', ParcDepenseController::class);
        Route::resource('parc-pleins', ParcPleinController::class);
        Route::resource('parc-maintenances', ParcMaintenanceController::class);
        Route::resource('parc-affectations', ParcAffectationController::class);
        Route::resource('parc-employee-missions', ParcEmployeeMissionController::class);
        Route::resource('parc-type-missions', ParcTypeMissionController::class);
        Route::resource('detfs', DetfController::class);
        Route::resource('budget-labels', BudgetLabelController::class);
        Route::resource('activites-quotidiennes', ActiviteQuotidienneController::class);

        Route::name('onfp.')->group(function () {
            Route::resource('activite-types', OnfpActiviteTypeController::class)
                ->parameters([
                    'activite-types' => 'activiteType',
                ]);

            Route::resource('activites', OnfpActiviteController::class)
                ->parameters([
                    'activites' => 'activite',
                ]);

            Route::resource('activites.indicateurs', OnfpActiviteIndicateurController::class)
                ->except(['show'])
                ->parameters([
                    'activites' => 'activite',
                    'indicateurs' => 'indicateur',
                ]);

            Route::resource('activites.documents', OnfpActiviteDocumentController::class)
                ->only(['index', 'create', 'store', 'destroy'])
                ->parameters([
                    'activites' => 'activite',
                    'documents' => 'document',
                ]);

            Route::get(
                'activites/{activite}/documents/{document}/view',
                [OnfpActiviteDocumentController::class, 'view']
            )->name('activites.documents.view');

            Route::resource(
                'activites.sous-activites',
                OnfpSousActiviteController::class
            )->parameters([
                'activites' => 'activite',
                'sous-activites' => 'sousActivite',
            ]);
            // Tâches directement rattachées à une activité
            Route::resource(
                'activites.taches',
                OnfpTacheActiviteController::class
            )->parameters([
                'activites' => 'activite',
                'taches' => 'tache',
            ]);

            // Tâches rattachées à une sous-activité
            Route::resource(
                'activites.sous-activites.taches',
                OnfpTacheActiviteController::class
            )->parameters([
                'activites' => 'activite',
                'sous-activites' => 'sousActivite',
                'taches' => 'tache',
            ]);

            Route::resource('tiers', OnfpTiersController::class)
                ->parameters([
                    'tiers' => 'tiers',
                ]);

            // Tiers intervenants attachés à une activité
            Route::resource('activites.tiers', OnfpActiviteTiersController::class)
                ->only(['index', 'store', 'update', 'destroy'])
                ->parameters([
                    'activites' => 'activite',
                    'tiers'     => 'lien',   // au lieu de 'tier'
                ]);

            // Commentaires sur une activité
            Route::post('activites/{activite}/commentaires', [OnfpActiviteCommentaireController::class, 'store'])
                ->name('activites.commentaires.store');

            // Commentaires sur une tâche (directement rattachée à l'activité)
            Route::post('activites/{activite}/taches/{tache}/commentaires', [OnfpActiviteCommentaireController::class, 'store'])
                ->name('activites.taches.commentaires.store');

            // Suppression (commune aux deux contextes, l'id du commentaire suffit)
            Route::delete('commentaires/{commentaire}', [OnfpActiviteCommentaireController::class, 'destroy'])
                ->name('commentaires.destroy');

            // Notifications de l'utilisateur connecté
            Route::get('notifications', [OnfpNotificationController::class, 'index'])
                ->name('notifications.index');

            Route::get('notifications/compteur', [OnfpNotificationController::class, 'compteurNonLues'])
                ->name('notifications.compteur');

            Route::post('notifications/{notification}/lue', [OnfpNotificationController::class, 'marquerLue'])
                ->name('notifications.marquer-lue');

            Route::post('notifications/tout-marquer-lu', [OnfpNotificationController::class, 'marquerToutesLues'])
                ->name('notifications.tout-marquer-lu');

            Route::delete('notifications/{notification}', [OnfpNotificationController::class, 'destroy'])
                ->name('notifications.destroy');

            // Annuaire des tags (pas de "show" dédié, un tag n'a pas de page détail utile)
            Route::resource('activite-tags', OnfpActiviteTagController::class)
                ->except(['show']);


            Route::get('dashboard-activites', [OnfpDashboardController::class, 'global'])
                ->name('dashboard.global')
                ->middleware('can:activite-view');
        });

        Route::prefix('notes-frais')->name('formations.notes-frais.')->group(function () {
            Route::get('/', [NoteFraisController::class, 'index'])->name('index');
            Route::get('/create', [NoteFraisController::class, 'create'])->name('create');
            Route::post('/', [NoteFraisController::class, 'store'])->name('store');
            Route::get('/{notes_frai}', [NoteFraisController::class, 'show'])->name('show');
            Route::get('/{notes_frai}/edit', [NoteFraisController::class, 'edit'])->name('edit');
            Route::put('/{notes_frai}', [NoteFraisController::class, 'update'])->name('update');
            Route::delete('/{notes_frai}', [NoteFraisController::class, 'destroy'])->name('destroy');

            Route::post('/{notes_frai}/soumettre', [NoteFraisController::class, 'soumettre'])->name('soumettre');
            Route::post('/{notes_frai}/valider', [NoteFraisController::class, 'valider'])->name('valider');
            Route::post('/{notes_frai}/marquer-payee', [NoteFraisController::class, 'marquerPayee'])->name('marquer-payee');
            Route::get('/{notes_frai}/pdf', [NoteFraisController::class, 'pdf'])->name('pdf');
        });

        /* Route::post('activites/{activite}/taches', [OnfpTacheActiviteController::class, 'store'])
        ->name('onfp.activites.taches.store'); */

        /* Route::post('activites/{activite}/sous-activites/{sousActivite}/taches', [OnfpTacheActiviteController::class, 'store'])
        ->name('onfp.activites.sous-activites.taches.store'); */

        Route::prefix('suivi')->group(function () {
            // Routes pour le suivi individuel
            Route::resource('individuels', SuiviPostIndividuelController::class);
            // Routes pour le suivi groupement
            Route::resource('groupements', SuiviPostGroupementController::class);
        });

        Route::prefix('detfs/{detf}')->group(function () {
            Route::resource('budget-items', DetfBudgetItemController::class);
        });

        // Page pour compléter le budget d'un DETF
        Route::get('detfs/{detf}/budget', [DetfBudgetItemController::class, 'editBudget'])
            ->name('detfs.budget.edit');

        // Pour stocker une ligne budgétaire
        Route::post('detfs/{detf}/budget-items', [DetfBudgetItemController::class, 'store'])
            ->name('detfs.budget-items.store');

        Route::get('/detfs/{detf}/export-word', [DetfController::class, 'exportWord'])->name('detfs.export.word');

        Route::middleware('admin')->group(function () {
            Route::get('/manuels', [BookController::class, 'index'])->name('manuels.index');
            Route::get('/manuels/create', [BookController::class, 'create'])->name('manuels.create');
            Route::post('/manuels', [BookController::class, 'store'])->name('manuels.store');
            Route::delete('/manuels/{id}', [BookController::class, 'destroy'])->name('manuels.destroy');
            Route::get('manuels/{id}/edit', [BookController::class, 'edit'])->name('manuels.edit');
            Route::put('manuels/{id}', [BookController::class, 'update'])->name('manuels.update');


            Route::get('/prisencharge', [FormulaireController::class, 'create'])->name('formulaire.create');
            Route::post('/prisencharge', [FormulaireController::class, 'store'])->name('formulaire.store');
            Route::get('/formulaire/confirmation/{formulaire}', [FormulaireController::class, 'confirmation'])
                ->name('formulaire.confirmation');
        });

        Route::get('/note_de_frais', function () {

            $path = public_path('EXEMPLAIRE_NOTE_DE_FRAIS_ACOMPTE_ET_DEFINITIVE.docx');

            if (!file_exists($path)) {
                abort(404);
            }

            return response()->file($path, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'Content-Disposition' => 'inline; filename="EXEMPLAIRE_NOTE_DE_FRAIS_ACOMPTE_ET_DEFINITIVE.docx"',
            ]);
        });

        Route::get('/decharge_transport', function () {

            $path = public_path('EXEMPLE_DECHARGE_TRANSPORT.docx');

            if (!file_exists($path)) {
                abort(404);
            }

            return response()->file($path, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'Content-Disposition' => 'inline; filename="EXEMPLE_DECHARGE_TRANSPORT.docx"',
            ]);
        });

        Route::prefix('support')
        ->name('support.')
        ->middleware(['auth'])
        ->group(function () {

            // Tableau de bord
            Route::get('/', [SupportTicketController::class, 'dashboard'])
                ->name('dashboard');


            // Tableau de bord de gestion des stocks
            Route::get('/stocks', [SupportStockController::class, 'dashboard'])
                ->name('stocks.dashboard');

            // Approvisionnements et suivi des fournisseurs
            Route::prefix('stocks/approvisionnements')
                ->name('stocks.approvisionnements.')
                ->controller(\App\Http\Controllers\Support\SupportApprovisionnementController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/export/excel', 'exporterExcel')->name('excel');
                    Route::get('/export/pdf', 'exporterPdf')->name('pdf');
        Route::get('/{id}', 'show')->whereNumber('id')->name('show');
                });

            // Alertes et rapports de stock
            Route::prefix('stocks/rapports')
                ->name('stocks.rapports.')
                ->controller(SupportStockRapportController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/alertes', 'alertes')->name('alertes');
                    Route::get('/mouvements', 'mouvements')->name('mouvements');
                    Route::get('/etat/excel', 'exporterEtatExcel')->name('etat.excel');
                    Route::get('/etat/pdf', 'exporterEtatPdf')->name('etat.pdf');
                    Route::get('/mouvements/excel', 'exporterMouvementsExcel')->name('mouvements.excel');
                    Route::get('/mouvements/pdf', 'exporterMouvementsPdf')->name('mouvements.pdf');
                });

            // Catalogue des stocks : catégories, unités, fournisseurs et articles
            Route::prefix('stocks/catalogue/{type}')
                ->name('stocks.catalogue.')
                ->controller(SupportStockCatalogueController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');
                    Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit');
                    Route::put('/{id}', 'update')->whereNumber('id')->name('update');
                    Route::patch('/{id}/toggle', 'toggle')->whereNumber('id')->name('toggle');
                });


            // Inventaires physiques des stocks
            Route::prefix('stocks/inventaires')
                ->name('stocks.inventaires.')
                ->controller(\App\Http\Controllers\Support\SupportInventaireStockController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');
                    Route::get('/create', 'create')->name('create');
                    Route::post('/', 'store')->name('store');
                    Route::get('/{id}/pdf', 'exporterPdf')
                        ->whereNumber('id')
                        ->name('pdf');

                    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
                    Route::post('/{id}/demarrer', 'demarrer')->whereNumber('id')->name('demarrer');
                    Route::get('/{id}/comptage', 'comptage')->whereNumber('id')->name('comptage');
                    Route::post('/{id}/comptage', 'enregistrerComptage')->whereNumber('id')->name('comptage.store');
                    Route::post('/{id}/soumettre', 'soumettre')->whereNumber('id')->name('soumettre');
                    Route::post('/{id}/valider', 'valider')->whereNumber('id')->name('valider');
                    Route::post('/{id}/rejeter', 'rejeter')->whereNumber('id')->name('rejeter');
                                        // Exports des inventaires physiques
                    Route::get('/{id}/export/fiche-comptage/excel', [
                        \App\Http\Controllers\Support\SupportInventaireStockExportController::class,
                        'ficheComptageExcel'
                    ])->whereNumber('id')->name('export.fiche-comptage.excel');

                    Route::get('/{id}/export/fiche-comptage/pdf', [
                        \App\Http\Controllers\Support\SupportInventaireStockExportController::class,
                        'ficheComptagePdf'
                    ])->whereNumber('id')->name('export.fiche-comptage.pdf');

                    Route::get('/{id}/export/ecarts/excel', [
                        \App\Http\Controllers\Support\SupportInventaireStockExportController::class,
                        'ecartsExcel'
                    ])->whereNumber('id')->name('export.ecarts.excel');

                    Route::get('/{id}/export/ecarts/pdf', [
                        \App\Http\Controllers\Support\SupportInventaireStockExportController::class,
                        'ecartsPdf'
                    ])->whereNumber('id')->name('export.ecarts.pdf');

                    Route::get('/{id}/export/recapitulatif/excel', [
                        \App\Http\Controllers\Support\SupportInventaireStockExportController::class,
                        'recapitulatifExcel'
                    ])->whereNumber('id')->name('export.recapitulatif.excel');

                    Route::get('/{id}/export/recapitulatif/pdf', [
                        \App\Http\Controllers\Support\SupportInventaireStockExportController::class,
                        'recapitulatifPdf'
                    ])->whereNumber('id')->name('export.recapitulatif.pdf');
                });

            // Gestion des tickets
            Route::get('/tickets', [SupportTicketController::class, 'index'])
                ->name('tickets.index');

            Route::get('/tickets/create', [SupportTicketController::class, 'create'])
                ->name('tickets.create');

            Route::post('/tickets', [SupportTicketController::class, 'store'])
                ->name('tickets.store');

            Route::get('/tickets/{ticket}', [SupportTicketController::class, 'show'])
                ->name('tickets.show');

                // Changement du statut
            Route::patch(
                '/tickets/{ticket}/statut',
                [SupportTicketController::class, 'changerStatut']
            )->name('tickets.statut.update');

            // Prise en charge
            Route::post('/tickets/{ticket}/prendre-en-charge', [
                SupportTicketController::class,
                'prendreEnCharge'
            ])->name('tickets.take-charge');

            Route::post(
                '/tickets/{ticket}/affecter',
                [SupportTicketController::class, 'affecter']
            )->name('tickets.assign');

            Route::post(
                '/tickets/{ticket}/commentaires',
                [SupportTicketController::class, 'ajouterCommentaire']
            )->name('tickets.commentaires.store');

            // Enregistrement d'une intervention
            Route::post(
                '/tickets/{ticket}/interventions',
                [SupportTicketController::class, 'enregistrerIntervention']
            )->name('tickets.interventions.store');

            // ==========================================
            // GESTION DU PARC INFORMATIQUE
            // ==========================================

            // Liste des équipements
            Route::get('/equipements', [
                SupportEquipementController::class,
                'index'
            ])->name('equipements.index');

            // Formulaire de création
            Route::get('/equipements/create', [
                SupportEquipementController::class,
                'create'
            ])->name('equipements.create');

            // Enregistrement
            Route::post('/equipements', [
                SupportEquipementController::class,
                'store'
            ])->name('equipements.store');

            // Modification
            Route::get('/equipements/{equipement}/edit', [
                SupportEquipementController::class,
                'edit'
            ])->name('equipements.edit');

            Route::put('/equipements/{equipement}', [
                SupportEquipementController::class,
                'update'
            ])->name('equipements.update');

            // Affectation
            Route::post('/equipements/{equipement}/affecter', [
                SupportEquipementController::class,
                'affecter'
            ])->name('equipements.affecter');

            // Retour
            Route::patch('/equipements/{equipement}/retourner', [
                SupportEquipementController::class,
                'retourner'
            ])->name('equipements.retourner');

            // Transfert
            Route::post('/equipements/{equipement}/transferer', [
                SupportEquipementController::class,
                'transferer'
            ])->name('equipements.transferer');

            // Réforme
            Route::patch('/equipements/{equipement}/reformer', [
                SupportEquipementController::class,
                'reformer'
            ])->name('equipements.reformer');

            // Consultation d'un équipement
            Route::get('/equipements/{equipement}', [
                SupportEquipementController::class,
                'show'
            ])->name('equipements.show');


            // ==========================================
            // GESTION DES INCIDENTS
            // ==========================================

            // Liste des incidents
            Route::get('/incidents', [
                SupportIncidentController::class,
                'index'
            ])->name('incidents.index');

            // Formulaire de déclaration
            Route::get('/incidents/create', [
                SupportIncidentController::class,
                'create'
            ])->name('incidents.create');

            // Enregistrement d'un incident
            Route::post('/incidents', [
                SupportIncidentController::class,
                'store'
            ])->name('incidents.store');

            // Consultation d'un incident
            Route::get('/incidents/{incident}', [
                SupportIncidentController::class,
                'show'
            ])->name('incidents.show');


            // Association de tickets à un incident
            Route::post('/incidents/{incident}/tickets', [
                SupportIncidentController::class,
                'associerTickets'
            ])->name('incidents.tickets.associer');

            // Retrait d'un ticket d'un incident
            Route::delete('/incidents/{incident}/tickets/{ticket}', [
                SupportIncidentController::class,
                'retirerTicket'
            ])->name('incidents.tickets.retirer');

            // Affectation du responsable
            Route::patch('/incidents/{incident}/responsable', [
                SupportIncidentController::class,
                'affecterResponsable'
            ])->name('incidents.responsable.update');

            // Changement du statut et suivi du traitement
            Route::patch('/incidents/{incident}/statut', [
                SupportIncidentController::class,
                'changerStatut'
            ])->name('incidents.statut.update');

            // Gestion des documents de stock
            Route::prefix('stocks/documents')
                ->name('stocks.documents.')
                ->controller(SupportStockDocumentController::class)
                ->group(function () {
                    Route::get('/', 'index')->name('index');

                    Route::get('/create/{type}', 'create')->name('create');
                    Route::post('/', 'store')->name('store');

                    Route::get('/employes/{type}/{id}', 'employesParEntite')
                        ->whereNumber('id')
                        ->name('employes');

                    Route::get('/{id}/pdf', 'exporterPdf')
                        ->whereNumber('id')
                        ->name('pdf');

                    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
                    Route::get('/{id}/edit', 'edit')->whereNumber('id')->name('edit');
                    Route::put('/{id}', 'update')->whereNumber('id')->name('update');

                    Route::post('/{id}/lignes', 'ajouterLigne')->name('lignes.store');
                    Route::put('/{id}/lignes/{ligne}', 'modifierLigne')->name('lignes.update');
                    Route::delete('/{id}/lignes/{ligne}', 'supprimerLigne')->name('lignes.destroy');

                    Route::post('/{id}/soumettre', 'soumettre')->name('soumettre');
                    Route::post('/{id}/valider', 'valider')->name('valider');
                    Route::post('/{id}/rejeter', 'rejeter')->name('rejeter');
                    Route::post('/{id}/annuler', 'annuler')
                            ->whereNumber('id')
                            ->name('annuler');
                });

        });
    });

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('/attestation/verifier', [AttestationController::class, 'verifier'])
        ->name('attestation.verifier');

    Route::get('/attestation_collective/verifier', [AttestationController::class, 'verifierCollective'])
        ->name('attestationCollective.verifier');

    // Vérification par code
    Route::controller(VerificationAttestationController::class)->group(function () {
        Route::get('/verifier-attestation', 'index')->name('attestation.verifier.page');
        Route::get('/verifier-attestation/recherche', 'recherche')->name('attestation.verifier.numero.recherche');
        Route::get('/verifier-numero/{numero}', 'afficher')->name('attestation.verifier.numero');
    });

    Route::resource('/contacts', ContactController::class);
    Route::get('/services-details', [ContactController::class, 'servicesDetails'])->name('services.details');
    Route::get('nos-modules', [ContactController::class, 'nosModules'])->name('nos-modules');

    Route::get('/guide', function () {
        $path = public_path('guide.pdf');

        if (! file_exists($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
        ]);
    });

    Route::get('/programme2025-1', function () {
        $path = public_path('programme2025-1.pdf');

        if (! file_exists($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
        ]);
    });

    Route::get('/programme2025-2', function () {
        $path = public_path('programme2025-2.pdf');

        if (! file_exists($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
        ]);
    });

    Route::get('/resultat_prises_en_charge', function () {
        $path = public_path('resultat_prises_en_charge.pdf');

        if (! file_exists($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="resultat_prises_en_charge.pdf"',
        ]);
    });

    Route::post('/formulaires/check', [ContactController::class, 'check'])->name('formulaires.check');

    /* Route::get('/inscriptioncontact', [InscriptioncontactController::class, 'create'])->name('inscriptioncontact'); */
    Route::get('/celebration-40-ans-onfp', [InscriptioncontactController::class, 'create'])->name('celebration-40-ans-onfp');
    Route::post('/inscriptioncontact/store', [InscriptioncontactController::class, 'store'])->name('inscriptioncontact.store');
    Route::get('/inscriptioncontact/merci', [InscriptioncontactController::class, 'merci'])->name('inscriptioncontact.merci');

    Route::post('/inscription/verifier', [InscriptioncontactController::class, 'check'])
        ->name('inscriptioncontact.check');

    /*   Route::get('/inscription/{id}/confirmation', [InscriptioncontactController::class, 'confirmation'])
        ->name('inscription.confirmation'); */

    /* Route::get('/inscription/{id}/questions', [InscriptionController::class, 'questions'])
        ->name('inscription.questions'); */

    Route::get('/Note_d_information_CAL_2025', function () {
        $path = public_path('Note_d_information_CAL_2025.pdf');

        if (! file_exists($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
        ]);
    });

    Route::get('/tdr-40-ans-onfp', function () {
        return response()->download(
            public_path('TDR_CELEBRATION_DES_40_ANS.pdf'),
            'TDR 40 ANS ONFP.pdf',
            ['Content-Type' => 'application/pdf']
        );
    })->name('tdr.download');
});

/* Route::get('/book/view/{filename}', [BookController::class, 'show'])->name('book.view'); */
Route::get('/manuel/view/{filename}', [BookController::class, 'show'])->name('manuel.view');
Route::get('/manuels/default', [BookController::class, 'showDefault'])->name('manuels.showDefault');

Route::get('/tutoriels/default', [TutorielController::class, 'showDefault'])->name('tutoriels.showDefault');
Route::get('/tutoriel/{tutoriel}', [TutorielController::class, 'show'])->name('tutoriel.view');

Route::middleware('auth')->group(function () {
    Route::resource('tutoriels', TutorielController::class)->except('show')->names([
        'index' => 'tutoriels.index',
    ]);
});

Route::post('/prise-en-charge/verifier', [VerificationPriseEnChargeController::class, 'verifier'])
    ->middleware('throttle:10,1')
    ->name('prise-en-charge.verifier');

require __DIR__ . '/auth.php';
