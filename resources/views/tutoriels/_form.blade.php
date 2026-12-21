{{-- Formulaire partagé : create.blade.php et edit.blade.php --}}
@php
    $lienActuel = old('lien', isset($tutoriel) ? 'https://www.youtube.com/watch?v=' . $tutoriel->youtube_id : '');
@endphp

<div class="row g-3">
    <div class="col-md-8">
        <label for="titre" class="form-label">Titre <span class="text-danger">*</span></label>
        <input type="text" id="titre" name="titre" maxlength="150"
            class="form-control @error('titre') is-invalid @enderror"
            value="{{ old('titre', $tutoriel->titre ?? '') }}" placeholder="Ex : Les différents métiers de couturier" required>
        @error('titre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    @php
        $categories = $categories ?? collect();
        $valeurCat = old('categorie', $tutoriel->categorie ?? '');
    @endphp
    <div class="col-md-4">
        <label for="tuto-categorie" class="form-label">Catégorie</label>
        <input type="text" id="tuto-categorie" name="categorie" maxlength="80" autocomplete="off"
            class="form-control @error('categorie') is-invalid @enderror"
            value="{{ $valeurCat }}" placeholder="Tapez ou choisissez une catégorie">
        @error('categorie')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div id="categorie-info" class="form-text"></div>

        @if (count($categories))
            <div class="d-flex flex-wrap gap-1 mt-2">
                @foreach ($categories as $cat)
                    <button type="button" class="btn btn-outline-secondary btn-sm categorie-chip"
                        data-valeur="{{ $cat }}">{{ $cat }}</button>
                @endforeach
            </div>
        @endif
    </div>

    <div class="col-12">
        <label for="lien" class="form-label">Lien YouTube <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-youtube text-danger"></i></span>
            <input type="text" id="lien" name="lien" maxlength="255"
                class="form-control @error('lien') is-invalid @enderror" value="{{ $lienActuel }}"
                placeholder="https://www.youtube.com/watch?v=..." autocomplete="off" required>
            @error('lien')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-text">Collez l'adresse de la vidéo (youtube.com, youtu.be ou shorts). Vous pouvez la mettre en
            « non répertoriée » sur YouTube.</div>
    </div>

    <div class="col-12" id="apercu-bloc" style="display:none;">
        <label class="form-label">Aperçu</label>
        <div class="ratio ratio-16x9" style="max-width:480px;">
            <iframe id="apercu" src="" title="Aperçu de la vidéo" allowfullscreen
                referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>
    </div>
    <div class="col-12" id="apercu-erreur" style="display:none;">
        <div class="text-danger small"><i class="bi bi-exclamation-triangle"></i> Ce lien ne ressemble pas à une
            adresse YouTube valide.</div>
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="4" maxlength="1000"
            class="form-control @error('description') is-invalid @enderror"
            placeholder="Quelques lignes pour expliquer ce que montre la vidéo">{{ old('description', $tutoriel->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="ordre" class="form-label">Ordre d'affichage</label>
        <input type="number" id="ordre" name="ordre" min="0" max="9999"
            class="form-control @error('ordre') is-invalid @enderror"
            value="{{ old('ordre', $tutoriel->ordre ?? 0) }}">
        <div class="form-text">Le plus petit s'affiche en premier.</div>
        @error('ordre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 d-flex align-items-center">
        <div class="form-check form-switch mt-md-3">
            <input type="hidden" name="actif" value="0">
            <input class="form-check-input" type="checkbox" role="switch" id="actif" name="actif" value="1"
                {{ old('actif', $tutoriel->actif ?? true) ? 'checked' : '' }}>
            <label class="form-check-label" for="actif">Visible sur le site</label>
        </div>
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ $bouton ?? 'Enregistrer' }}</button>
    <a href="{{ route('tutoriels.index') }}" class="btn btn-secondary">Annuler</a>
</div>

@push('scripts')
    <script>
        // Aperçu de la vidéo YouTube
        (function() {
            const input = document.getElementById('lien');
            const bloc = document.getElementById('apercu-bloc');
            const frame = document.getElementById('apercu');
            const erreur = document.getElementById('apercu-erreur');

            function extraireId(valeur) {
                valeur = (valeur || '').trim();
                const m = valeur.match(/(?:youtu\.be\/|v=|embed\/|shorts\/)([A-Za-z0-9_-]{11})/);
                if (m) return m[1];
                return /^[A-Za-z0-9_-]{11}$/.test(valeur) ? valeur : null;
            }

            function maj() {
                const valeur = input.value.trim();
                const id = extraireId(valeur);
                bloc.style.display = id ? '' : 'none';
                erreur.style.display = (!id && valeur) ? '' : 'none';
                const cible = id ? 'https://www.youtube-nocookie.com/embed/' + id + '?rel=0' : '';
                if (frame.getAttribute('src') !== cible) frame.setAttribute('src', cible);
            }

            input.addEventListener('input', maj);
            maj();
        })();

        // Catégorie : saisie libre + suggestions des catégories existantes
        (function() {
            const champ = document.getElementById('tuto-categorie');
            const info = document.getElementById('categorie-info');
            const chips = document.querySelectorAll('.categorie-chip');
            const norm = s => s.trim().toLowerCase();

            function maj() {
                const v = norm(champ.value);
                let exacte = false;
                chips.forEach(chip => {
                    const c = norm(chip.dataset.valeur);
                    chip.style.display = (!v || c.includes(v)) ? '' : 'none';
                    const actif = c === v;
                    chip.classList.toggle('btn-success', actif);
                    chip.classList.toggle('btn-outline-secondary', !actif);
                    if (actif) exacte = true;
                });
                if (!v) info.textContent = 'Laissez vide pour la catégorie « Général ».';
                else if (exacte) info.textContent = 'Catégorie existante.';
                else info.textContent = "Nouvelle catégorie : elle sera créée à l'enregistrement.";
            }

            chips.forEach(chip => chip.addEventListener('click', () => {
                champ.value = chip.dataset.valeur;
                maj();
                champ.focus();
            }));

            // Si vous tapez « inscription » alors que « Inscription » existe, on reprend l'écriture exacte
            champ.addEventListener('change', () => {
                chips.forEach(chip => {
                    if (norm(chip.dataset.valeur) === norm(champ.value)) champ.value = chip.dataset.valeur;
                });
                maj();
            });

            champ.addEventListener('input', maj);
            maj();
        })();
    </script>
@endpush