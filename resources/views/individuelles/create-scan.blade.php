@extends('layout.user-layout')

@section('title', 'ONFP - Nouvelle demande avec scan de la pièce')

@section('space-work')
    <section class="section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('individuelles.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Retour à la liste
                </a>
                <h4 class="mb-0 text-center flex-grow-1">Demande individuelle avec scan de la CNI</h4>
                <div style="width:120px"></div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('addIndividuelle') }}" id="scanForm">
                @csrf
                <input type="hidden" name="scan_token" id="scan_token" value="{{ old('scan_token') }}">
                <input type="hidden" name="type_piece" value="cni">

                <h5 class="mb-3">1. Pièce d'identité</h5>
                <div class="row g-3 mb-2">
                    @foreach (['recto' => 'Recto', 'verso' => 'Verso'] as $face => $libelle)
                        <div class="col-md-6">
                            <label class="form-label" for="{{ $face }}">{{ $libelle }}</label>
                            {{-- Pas d'attribut name : les images ne partent pas avec le formulaire final --}}
                            <input type="file" id="{{ $face }}" class="form-control form-control-sm"
                                accept="image/jpeg,image/png">
                            <img id="apercu_{{ $face }}" class="img-fluid rounded border mt-2 d-none"
                                alt="Aperçu {{ $libelle }}">
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-primary" id="btnLire">Lire la pièce</button>
                <span id="etat" class="ms-2 small" role="status"></span>

                {{-- camera photo --}}
                <div id="bloc_photo" class="mt-3 d-none">
                    <img id="apercu_photo" class="rounded border" style="width:110px" alt="Photo extraite de la carte">
                    <div class="form-check mt-1">
                        <input class="form-check-input" type="checkbox" name="utiliser_photo" value="1" id="utiliser_photo" checked>
                        <label class="form-check-label small" for="utiliser_photo">Utiliser comme photo du bénéficiaire</label>
                    </div>
                </div>
                {{-- fin camera photo --}}

                <h5 class="mt-4 mb-3">2. Identité (à vérifier)</h5>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Civilité <span class="required">*</span></label>
                        <select name="civilite" id="civilite" class="form-select form-select-sm" required>
                            <option value="">-- Choisir --</option>
                            <option value="M." @selected(old('civilite') === 'M.')>Monsieur</option>
                            <option value="Mme" @selected(old('civilite') === 'Mme')>Madame</option>
                        </select>
                    </div>
                    @foreach ([
                        'cin' => ['NIN', 'num_cin'],
                        'firstname' => ['Prénom', 'firstname'],
                        'lastname' => ['Nom', 'lastname'],
                        'date_naissance' => ['Date de naissance', 'datepicker'],
                        'lieu_naissance' => ['Lieu de naissance', 'lieu_naissance'],
                    ] as $nom => [$libelle, $id])
                        <div class="col-md-4">
                            <label class="form-label" for="{{ $id }}">{{ $libelle }} <span class="required">*</span></label>
                            <input type="text" name="{{ $nom }}" id="{{ $id }}" value="{{ old($nom) }}"
                                class="form-control form-control-sm @error($nom) is-invalid @enderror"
                                @if ($nom === 'cin') minlength="13" maxlength="14" inputmode="numeric" @endif
                                @if ($nom === 'date_naissance') placeholder="JJ/MM/AAAA" @endif required>
                        </div>
                    @endforeach
                </div>

                <h5 class="mt-4 mb-3">3. Formation et coordonnées</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Formation sollicitée <span class="required">*</span></label>
                        <input type="text" name="module" id="module_name" value="{{ old('module') }}"
                            class="form-control form-control-sm" required>
                        <div id="countryList"></div>
                    </div>
                    <div class="col-md-6">
                        <label for="projet" class="form-label">Partenaire / Projet / Programme</label>
                        <select name="projet" class="form-select  @error('projet') is-invalid @enderror"
                            aria-label="Select" id="select-field-projet" data-placeholder="Choisir" required>
                            <option>{{ old('projet') }}</option>
                            <option value="null">Aucun</option>
                                @foreach ($projets as $projet)
                                    <option value="{{ $projet?->sigle }}">
                                        {{ $projet?->sigle }}
                                    </option>
                                @endforeach
                        </select>
                         @error('projet')
                            <span class="invalid-feedback" role="alert">
                                <div>{{ $message }}</div>
                            </span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Lieu de formation (Département) <span class="required">*</span></label>
                        <select name="departement" id="select-field-departement-indiv"
                            class="form-select form-select-sm" required>
                            <option value="">Choisir la localité</option>
                            @foreach ($departements as $departement)
                                <option value="{{ $departement->nom }}" @selected(old('departement') === $departement->nom)>
                                    {{ $departement->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date de dépôt <span class="required">*</span></label>
                        <input type="datetime-local" name="date_depot" class="form-control form-control-sm"
                            value="{{ old('date_depot', now()->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Téléphone personnel <span class="required">*</span></label>
                        <input type="text" name="telephone" maxlength="9" value="{{ old('telephone') }}"
                            class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">Adresse e-mail <small class="text-muted">(facultatif)</small></label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" maxlength="255"
                            class="form-control form-control-sm @error('email') is-invalid @enderror"
                            placeholder="exemple@exemple.com">
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Adresse <span class="required">*</span></label>
                        <input type="text" name="adresse" id="adresse" value="{{ old('adresse') }}"
                            class="form-control form-control-sm" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Niveau d’étude <span class="required">*</span></label>
                        <select name="niveau_etude" class="form-select form-select-sm" required>
                            <option value="">Choisir niveau étude</option>
                            @foreach (['Aucun', 'Arabe', 'Elementaire', 'Secondaire', 'Moyen', 'Supérieur'] as $niveau)
                                <option value="{{ $niveau }}" @selected(old('niveau_etude') === $niveau)>{{ $niveau }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <button type="submit" class="btn btn-success btn-sm mt-4">Enregistrer la demande</button>
            </form>
        </div>
    </section>

    <script>
        (() => {
            const $ = (id) => document.getElementById(id);
            const etat = (texte, classe = 'text-muted') => {
                $('etat').textContent = texte;
                $('etat').className = 'ms-2 small ' + classe;
            };

            // Réduit la photo et applique son orientation avant l'envoi
            async function reduire(fichier, max = 1600) {
                const img = await createImageBitmap(fichier, { imageOrientation: 'from-image' });
                const ratio = Math.min(1, max / Math.max(img.width, img.height));
                const canvas = document.createElement('canvas');
                canvas.width = Math.round(img.width * ratio);
                canvas.height = Math.round(img.height * ratio);
                canvas.getContext('2d').drawImage(img, 0, 0, canvas.width, canvas.height);
                return new Promise((ok) => canvas.toBlob(ok, 'image/jpeg', 0.85));
            }

            ['recto', 'verso'].forEach((face) => $(face).addEventListener('change', () => {
                const fichier = $(face).files[0];
                // Une nouvelle photo annule la lecture précédente
                $('scan_token').value = '';
                if (!fichier) return;
                $('apercu_' + face).src = URL.createObjectURL(fichier);
                $('apercu_' + face).classList.remove('d-none');
            }));

            $('btnLire').addEventListener('click', async () => {
                if (!$('recto').files[0] || !$('verso').files[0]) {
                    return etat('Ajoutez le recto et le verso.', 'text-danger');
                }
                $('btnLire').disabled = true;
                etat('Lecture en cours…');
                try {
                    const corps = new FormData();
                    corps.append('_token', '{{ csrf_token() }}');
                    corps.append('recto', await reduire($('recto').files[0]), 'recto.jpg');
                    corps.append('verso', await reduire($('verso').files[0]), 'verso.jpg');

                    const reponse = await fetch('{{ route('individuelles.scan.lire') }}', {
                        method: 'POST', body: corps, headers: { Accept: 'application/json' },
                    });
                    const json = await reponse.json();
                    if (!reponse.ok) throw new Error(json.message);

                    $('scan_token').value = json.jeton;
                    //camera photo
                    $('apercu_photo').src = json.photo;
                    $('bloc_photo').classList.remove('d-none');
                    //fin camera photo
                    if (!json.donnees) {
                        return etat('Lecture impossible : saisissez les champs à la main.', 'text-warning');
                    }

                    const d = json.donnees;
                    const cibles = {
                        num_cin: d.nin, firstname: d.prenom, lastname: d.nom,
                        datepicker: d.date_naissance, lieu_naissance: d.lieu_naissance, civilite: d.civilite, adresse: d.adresse,
                    };
                    let manquants = 0;
                    for (const [id, valeur] of Object.entries(cibles)) {
                        $(id).value = valeur;
                        if (!valeur) manquants++;
                    }
                    const remarques = [...d.alertes];
                    if (manquants) remarques.unshift(`${manquants} champ(s) non lu(s)`);
                    etat(remarques.length
                        ? `À vérifier : ${remarques.join(' ; ')}.`
                        : 'Lecture terminée : vérifiez les champs avec la carte.',
                        remarques.length ? 'text-warning' : 'text-success');
                } catch (e) {
                    etat(e.message || 'Erreur pendant la lecture.', 'text-danger');
                } finally {
                    $('btnLire').disabled = false;
                }
            });

            $('scanForm').addEventListener('submit', (e) => {
                if (!$('scan_token').value) {
                    e.preventDefault();
                    etat('Cliquez sur « Lire la pièce » avant d’enregistrer.', 'text-danger');
                    $('btnLire').scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        })();
    </script>
    <script>
    (() => {
        const tactile = window.matchMedia('(pointer: coarse)').matches;

        ['recto', 'verso'].forEach((face) => {
            const champ = document.getElementById(face);
            // Sans "capture", le champ propose la galerie et les fichiers
            champ.removeAttribute('capture');

            const bouton = document.createElement('button');
            bouton.type = 'button';
            bouton.className = 'btn btn-sm btn-outline-primary mt-2';
            bouton.textContent = tactile ? 'Appareil photo' : 'Utiliser la webcam';
            champ.after(bouton);

            // Téléphone et tablette : ouvrir l'appareil photo
            if (tactile) {
                bouton.addEventListener('click', () => {
                    champ.setAttribute('capture', 'environment');
                    champ.click();
                });
                champ.addEventListener('click', (e) => {
                    if (e.isTrusted) champ.removeAttribute('capture');
                });
                return;
            }

            // Ordinateur : webcam
            const video = document.createElement('video');
            video.className = 'w-100 rounded border mt-2 d-none';
            video.autoplay = true;
            video.playsInline = true;
            bouton.after(video);

            let flux = null;
            const arreter = () => {
                flux?.getTracks().forEach((piste) => piste.stop());
                flux = null;
                video.classList.add('d-none');
                bouton.textContent = 'Utiliser la webcam';
            };

            bouton.addEventListener('click', async () => {
                if (!flux) {
                    if (!navigator.mediaDevices?.getUserMedia) {
                        return alert('Webcam indisponible : la page doit être en HTTPS.');
                    }
                    try {
                        flux = await navigator.mediaDevices.getUserMedia({
                            video: { width: { ideal: 1920 }, height: { ideal: 1080 } },
                        });
                    } catch (e) {
                        return alert('Accès à la caméra refusé ou aucune caméra détectée.');
                    }
                    video.srcObject = flux;
                    video.classList.remove('d-none');
                    bouton.textContent = 'Prendre la photo';
                    return;
                }

                if (!video.videoWidth) return;
                const toile = document.createElement('canvas');
                toile.width = video.videoWidth;
                toile.height = video.videoHeight;
                toile.getContext('2d').drawImage(video, 0, 0);
                toile.toBlob((image) => {
                    const transfert = new DataTransfer();
                    transfert.items.add(new File([image], face + '.jpg', { type: 'image/jpeg' }));
                    champ.files = transfert.files;
                    champ.dispatchEvent(new Event('change'));
                    arreter();
                }, 'image/jpeg', 0.9);
            });

            champ.addEventListener('change', () => flux && arreter());
        });
    })();
</script>
@endsection
