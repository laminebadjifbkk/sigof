@extends('layout.admin')

@section('title', 'Administration — Utilisateurs')
@section('heading', 'Utilisateurs')
@section('subtitle')
    {{ $users->total() }} {{ $users->total() > 1 ? 'comptes enregistrés' : 'compte enregistré' }}
@endsection

@section('actions')
    <a class="btn" href="{{ route('admin.users.create') }}">Nouvel utilisateur</a>
@endsection

@push('styles')
<style>
    .users-tabs {
        display:flex;
        gap:4px;
        border-bottom:1px solid var(--line);
        margin:-6px -6px 16px;
        padding:0 6px;
        overflow-x:auto
    }
    .users-tabs a {
        display:inline-flex;
        align-items:center;
        gap:5px;
        padding:10px 12px;
        color:var(--muted);
        white-space:nowrap;
        border-bottom:2px solid transparent;
        margin-bottom:-1px;
        font-size:14px
    }
    .users-tabs a.on {
        color:var(--ink);
        font-weight:600;
        border-color:var(--accent)
    }
    .users-tabs b {
        font-size:12px;
        background:var(--bg);
        border-radius:9px;
        padding:1px 7px
    }
    .users-tools {
        display:flex;
        gap:10px;
        flex-wrap:wrap;
        margin-bottom:16px
    }
    .users-tools input {
        flex:1;
        min-width:220px
    }
    .users-tools input {
        height:38px;
        padding:0 12px;
        border:1px solid var(--line);
        border-radius:8px;
        background:var(--bg);
        color:var(--ink);
        font:inherit
    }
    .sm {
        display:inline-flex;
        align-items:center;
        justify-content:center;
        min-height:32px;
        padding:5px 10px;
        border:1px solid var(--line);
        border-radius:6px;
        background:var(--surface);
        color:var(--ink);
        font:inherit;
        font-size:12px;
        cursor:pointer;
        white-space:nowrap
    }
    .sm:hover {border-color:var(--muted)}
    .sm.danger {color:var(--bad)}
    .table-wrap {overflow-x:auto}
    .users-table {
        width:100%;
        min-width:760px;
        border-collapse:collapse
    }
    .users-table th {
        padding:12px;
        text-align:left;
        font-size:12px;
        color:var(--muted);
        font-weight:600;
        white-space:nowrap;
        border-bottom:1px solid var(--line)
    }
    .users-table td {
        padding:13px 12px;
        border-bottom:1px solid var(--line);
        vertical-align:middle;
        font-size:14px
    }
    .user-name {font-weight:600}
    .muted {font-size:12px;color:var(--muted);margin-top:3px}
    .status {
        display:inline-block;
        padding:4px 9px;
        border-radius:20px;
        font-size:12px;
        font-weight:600;
        white-space:nowrap
    }
    .verified {background:var(--ok-bg);color:var(--ok)}
    .unverified {background:var(--warn-bg);color:var(--warn)}
    .role {
        display:inline-block;
        margin:2px 3px 2px 0;
        padding:4px 8px;
        border-radius:6px;
        background:var(--info-bg);
        color:var(--info);
        font-size:12px;
        white-space:nowrap
    }
    .actions {
        display:flex;
        gap:6px;
        justify-content:flex-end;
        flex-wrap:wrap
    }
    .actions form {margin:0}
    .flash {
        padding:12px 14px;
        border-radius:8px;
        margin-bottom:14px;
        font-size:14px
    }
    .flash.success {background:var(--ok-bg);color:var(--ok)}
    .flash.warning {background:var(--warn-bg);color:var(--warn)}
    .flash.error {background:var(--bad-bg);color:var(--bad)}
    .empty {text-align:center;padding:34px;color:var(--muted)}
    .pagination {margin-top:16px}
    .pagination nav {
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:12px;
        flex-wrap:wrap
    }
    .pagination nav div {display:flex;gap:5px;align-items:center;flex-wrap:wrap}
    .pagination a,.pagination span {
        padding:6px 10px;
        border:1px solid var(--line);
        border-radius:6px;
        font-size:13px
    }
    .pagination [aria-current=page] span {
        background:var(--ink);
        color:var(--bg);
        border-color:var(--ink)
    }
    .pagination [aria-disabled=true] span {opacity:.4}
    @media(max-width:700px) {
        .users-table {min-width:700px}
        .users-tools input {min-width:100%}
    }
</style>
@endpush

@section('content')
<div class="card">

    @if(session('success'))
        <div class="flash success">{{ session('success') }}</div>
    @endif
    @if(session('warning'))
        <div class="flash warning">{{ session('warning') }}</div>
    @endif
    @if(session('error'))
        <div class="flash error">{{ session('error') }}</div>
    @endif

    <nav class="users-tabs" aria-label="Filtrer les utilisateurs">
        <a href="{{ route('admin.users.index', array_merge(request()->except('page', 'verification'), ['verification' => 'all'])) }}"
           class="{{ $verification === 'all' ? 'on' : '' }}"
           @if($verification === 'all') aria-current="page" @endif>
            Tous <b>{{ \App\Models\User::count() }}</b>
        </a>
        <a href="{{ route('admin.users.index', array_merge(request()->except('page', 'verification'), ['verification' => 'verified'])) }}"
           class="{{ $verification === 'verified' ? 'on' : '' }}"
           @if($verification === 'verified') aria-current="page" @endif>
            Vérifiés <b>{{ \App\Models\User::whereNotNull('email_verified_at')->count() }}</b>
        </a>
        <a href="{{ route('admin.users.index', array_merge(request()->except('page', 'verification'), ['verification' => 'pending'])) }}"
           class="{{ $verification === 'pending' ? 'on' : '' }}"
           @if($verification === 'pending') aria-current="page" @endif>
            En attente <b>{{ \App\Models\User::whereNull('email_verified_at')->count() }}</b>
        </a>
    </nav>

    <form method="GET" action="{{ route('admin.users.index') }}" class="users-tools">
        <input type="hidden" name="verification" value="{{ $verification }}">
        <input type="search" name="q" value="{{ request('q') }}"
               placeholder="Rechercher par nom ou adresse e-mail…"
               aria-label="Rechercher un utilisateur">
        <button class="btn" type="submit">Rechercher</button>
        @if(request()->filled('q'))
            <a class="sm" href="{{ route('admin.users.index', ['verification' => $verification]) }}">
                Réinitialiser
            </a>
        @endif
    </form>

    <div class="table-wrap">
        <table class="users-table">
            <thead>
                <tr>
                    <th>Utilisateur</th>
                    <th>Rôle</th>
                    <th>Vérification e-mail</th>
                    <th>Création</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="user-name">{{ $user->name }}</div>
                            <div class="muted">{{ $user->email }}</div>
                            @if($user->id === 1)
                                <div class="muted">Compte principal protégé</div>
                            @endif
                        </td>
                        <td>
                            @forelse($user->getRoleNames() as $role)
                                <span class="role">{{ $role }}</span>
                            @empty
                                <span class="muted">Aucun rôle</span>
                            @endforelse
                        </td>
                        <td>
                            @if($user->hasVerifiedEmail())
                                <span class="status verified">Vérifié</span>
                            @else
                                <span class="status unverified">En attente</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at?->format('d/m/Y') ?? '—' }}</td>
                        <td>
                            <div class="actions">
                                <a class="sm" href="{{ route('admin.users.edit', $user) }}">Modifier</a>

                                @if(!$user->hasVerifiedEmail())
                                    <form method="POST"
                                          action="{{ route('admin.users.resend-password-link', $user) }}"
                                          onsubmit="return confirm('Renvoyer le lien de définition du mot de passe à {{ addslashes($user->email) }} ?')">
                                        @csrf
                                        <button class="sm" type="submit">Renvoyer le lien</button>
                                    </form>
                                @endif

                                @if($user->id !== 1 && $user->id !== auth()->id())
                                    <form method="POST"
                                          action="{{ route('admin.users.destroy', $user) }}"
                                          onsubmit="return confirm('Supprimer définitivement le compte de {{ addslashes($user->name) }} ? Cette action est irréversible.')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="sm danger" type="submit">Supprimer</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty">
                            Aucun utilisateur ne correspond à ces critères.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>
</div>
@endsection
