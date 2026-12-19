<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script type="text/javascript">
        function callbackThen(response) {
            response.json().then(function (data) {
                console.log(data);
                if (data.success && data.score > 0.5) {
                    console.log('recaptcha valid');
                } else {
                    document.getElementById('resetForm').addEventListener('submit', function (event) {
                        event.preventDefault();
                        alert('Erreur reCAPTCHA : veuillez réessayer.');
                    });
                }
            });
        }

        function callbackCatch(error) {
            console.error('Error:', error)
        }
    </script>

    {!! htmlScriptTagJsApi([
    'callback_then' => 'callbackThen',
    'callback_catch' => 'callbackCatch',
]) !!}
    <title>Nouveau mot de passe</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <link href="{{ asset('assets/img/favicon-32x32.png') }}" rel="icon">
    <link href="{{ asset('assets/img/favicon-32x32.png') }}" rel="apple-touch-icon">

    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/login.css') }}" rel="stylesheet">

    <style>
        /* Bouton afficher / masquer le mot de passe */
        .field .toggle-pass {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: 0;
            padding: 4px 6px;
            color: #6c757d;
            cursor: pointer;
            line-height: 1;
        }

        .field .toggle-pass:hover {
            color: #212529;
        }

        .field input.has-toggle {
            padding-right: 42px;
        }
    </style>
</head>

<body class="login-page">
    <main class="login-wrapper">

        {{-- ===== Panneau marque ===== --}}
        <aside class="login-brand">
            <div class="brand-top">
                <a href="{{ route('accueil') }}" class="brand-logo-card" title="ONFP — Accueil">
                    <img src="{{ asset('assets/img/ONFP_photo-profil_1080x1080.png') }}" alt="Logo ONFP">
                </a>
            </div>

            <div class="brand-middle">
                <h1>Nouveau<br>mot de passe</h1>
                <p class="lead">Dernière étape : choisissez un mot de passe sécurisé pour retrouver l'accès à votre
                    compte ONFP.</p>

                <ul class="brand-features">
                    <li>
                        <span class="ico"><i class="bi bi-envelope-check"></i></span>
                        Confirmez l'adresse e-mail de votre compte
                    </li>
                    <li>
                        <span class="ico"><i class="bi bi-key"></i></span>
                        Saisissez votre nouveau mot de passe
                    </li>
                    <li>
                        <span class="ico"><i class="bi bi-shield-check"></i></span>
                        Confirmez-le pour valider le changement
                    </li>
                </ul>
            </div>

            <div class="brand-bottom">
                <span class="tricolor"></span>
                <span>Office National de Formation Professionnelle</span>
            </div>
        </aside>

        {{-- ===== Panneau formulaire ===== --}}
        <section class="login-form-side">
            <div class="login-card">

                <a href="{{ route('accueil') }}" class="mobile-logo" title="ONFP — Accueil">
                    <img src="{{ asset('assets/img/ONFP_photo-profil_1080x1080.png') }}" alt="Logo ONFP">
                </a>

                <span class="tricolor short"></span>
                <h2>Réinitialisation</h2>
                <p class="subtitle">Entrez votre nouveau mot de passe ci-dessous.</p>

                <form id="resetForm" class="needs-validation" novalidate method="POST"
                    action="{{ route('password.store') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    {{-- Adresse e-mail --}}
                    <div class="mb-4">
                        <label for="email" class="field-label">Adresse e-mail <span class="text-danger">*</span></label>
                        <div class="field">
                            <i class="bi bi-envelope"></i>
                            <input type="email" name="email" id="email"
                                class="form-control @error('email') is-invalid @enderror" required
                                placeholder="nom@exemple.com" value="{{ old('email', $request->email) }}"
                                autocomplete="username">
                        </div>
                        @error('email')
                            <span class="invalid-text">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Nouveau mot de passe --}}
                    <div class="mb-4">
                        <label for="password" class="field-label">Nouveau mot de passe <span
                                class="text-danger">*</span></label>
                        <div class="field">
                            <i class="bi bi-key"></i>
                            <input type="password" name="password" id="password"
                                class="form-control has-toggle @error('password') is-invalid @enderror" required
                                placeholder="Votre nouveau mot de passe" autocomplete="new-password" autofocus>
                            <button class="toggle-pass" type="button" id="togglePassword"
                                aria-label="Afficher ou masquer le mot de passe">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="invalid-text">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Confirmation --}}
                    <div class="mb-4">
                        <label for="password_confirmation" class="field-label">Confirmez le mot de passe <span
                                class="text-danger">*</span></label>
                        <div class="field">
                            <i class="bi bi-key"></i>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-control has-toggle @error('password_confirmation') is-invalid @enderror"
                                required placeholder="Confirmez votre mot de passe" autocomplete="new-password">
                            <button class="toggle-pass" type="button" id="toggleConfirmPassword"
                                aria-label="Afficher ou masquer la confirmation">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <span class="invalid-text">{{ $message }}</span>
                        @enderror
                    </div>

                    <button class="btn-onfp" type="submit" id="submitBtn">
                        <span class="label">Réinitialiser</span>
                        <i class="bi bi-check2-circle"></i>
                    </button>
                </form>

                <div class="login-footer">
                    <a class="back-home" href="{{ url('/login') }}">
                        <i class="bi bi-arrow-left"></i> Retour à la connexion
                    </a>
                </div>

                <div class="credits">
                    &copy; {{ date('Y') }} <a href="https://www.onfp.sn/" target="_blank"
                        rel="noopener"><strong>ONFP</strong></a> — Tous droits réservés
                </div>
            </div>
        </section>
    </main>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        // Afficher / masquer un champ mot de passe
        function bindToggle(buttonId, inputId) {
            document.getElementById(buttonId).addEventListener("click", function () {
                const input = document.getElementById(inputId);
                const icon = this.querySelector("i");
                const show = input.type === "password";
                input.type = show ? "text" : "password";
                icon.classList.toggle("bi-eye", !show);
                icon.classList.toggle("bi-eye-slash", show);
            });
        }
        bindToggle("togglePassword", "password");
        bindToggle("toggleConfirmPassword", "password_confirmation");

        // Validation + état de chargement du bouton
        document.getElementById("resetForm").addEventListener("submit", function (event) {
            const pwd = document.getElementById("password");
            const conf = document.getElementById("password_confirmation");
            conf.setCustomValidity(pwd.value !== conf.value ? "Les mots de passe ne correspondent pas." : "");

            if (!this.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                this.classList.add("was-validated");
                return;
            }
            const btn = document.getElementById("submitBtn");
            setTimeout(function () {
                btn.disabled = true;
                btn.querySelector(".label").textContent = "Enregistrement…";
                btn.querySelector("i").className = "spinner-border spinner-border-sm";
            }, 10);
        });
    </script>

</body>

</html>
