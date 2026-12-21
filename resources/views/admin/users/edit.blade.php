@extends('layout.admin')

@section('title', 'Administration — Modifier un utilisateur')
@section('heading', 'Modifier un utilisateur')
@section('subtitle')Compte #{{ $user->id }}@endsection

@section('actions')
    <a class="btn" href="{{ route('admin.users.index') }}">Retour à la liste</a>
@endsection

@push('styles')
<style>
    .form-card {max-width:760px}
    .account-info {
        padding:14px 16px;
        background:var(--bg);
        border-radius:8px;
        margin-bottom:22px;
        font-size:13px;
        line-height:1.7
    }
    .field {display:grid;gap:7px;margin-bottom:18px}
    .field label {font-size:14px;font-weight:600}
    .field input,.field select {
        width:100%;
        min-height:42px;
        padding:9px 12px;
        border:1px solid var(--line);
        border-radius:8px;
        background:var(--bg);
        color:var(--ink);
        font:inherit
    }
    .field input:focus,.field select:focus {
        outline:2px solid var(--accent);
        outline-offset:1px
    }
    .field select:disabled {opacity:.7;cursor:not-allowed}
    .hint {font-size:12px;color:var(--muted)}
    .error {font-size:13px;color:var(--bad)}
    .alert {
        padding:12px 14px;
        background:var(--bad-bg);
        color:var(--bad);
        border-radius:8px;
        margin-bottom:18px;
        font-size:14px
    }
    .form-actions {display:flex;gap:10px;flex-wrap:wrap;margin-top:24px}
    .btn.secondary {
        background:var(--surface);
        color:var(--ink);
        border:1px solid var(--line)
    }
</style>
@endpush

@section('content')
<div class="card form-card">

    <div class="account-info">
        <strong>Compte utilisateur :</strong> #{{ $user->id }}<br>
        <strong>État de l'adresse e-mail :</strong>
        @if($user->hasVerifiedEmail())
            <span style="color:var(--ok);font-weight:600">Vérifiée</span>
        @else
            <span style="color:var(--warn);font-weight:600">En attente de vérification</span>
        @endif

        <div class="hint" style="margin-top:7px">
            @if($user->id === 1)
                Ce compte principal est protégé. Son rôle Super Administrateur ne peut pas être rétrogradé.
            @else
                Toute modification de l'adresse e-mail nécessitera une nouvelle vérification.
            @endif
        </div>
    </div>

    @if($errors->any())
        <div class="alert">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul style="padding-left:20px;margin-top:7px">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="name">Nom complet</label>
            <input id="name" name="name" type="text"
                   value="{{ old('name', $user->name) }}"
                   required maxlength="255" autocomplete="name">
            @error('name')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input id="email" name="email" type="email"
                   value="{{ old('email', $user->email) }}"
                   required maxlength="255" autocomplete="email">
            @error('email')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="field">
            <label for="role">Rôle</label>

            @if($user->id === 1)
                <input type="text" value="super-admin" disabled>
                <input type="hidden" name="role" value="super-admin">
                <span class="hint">Le rôle du compte ID 1 est verrouillé.</span>
            @else
                <select id="role" name="role" required>
                    <option value="">Sélectionner un rôle</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}"
                            @selected(old('role', $user->getRoleNames()->first()) === $role)>
                            {{ $role }}
                        </option>
                    @endforeach
                </select>
            @endif

            @error('role')<span class="error">{{ $message }}</span>@enderror
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn secondary" href="{{ route('admin.users.index') }}">Annuler</a>
        </div>
    </form>
</div>
@endsection
