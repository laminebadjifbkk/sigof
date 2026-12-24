@extends('layout.user-layout')
@section('title', 'ONFP | FORMATIONS')
@section('space-work')

    <div class="pagetitle">
        {{-- <h1>Data Tables</h1> --}}
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                <li class="breadcrumb-item">Tables</li>
                <li class="breadcrumb-item active">Données</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->
    {{-- <section class="section dashboard">
        <div class="row">
            <!-- Left side columns -->
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-12 pt-5">
                        <div class="row">

                            <div class="col-12 col-md-4 col-lg-2 col-sm-12 col-xs-12 col-xxl-2">
                                <div class="card info-card customers-card revenue-card shadow-sm" style="max-width: 220px;">
                                    <div class="card-body p-2">
                                        <h5 class="card-title text-truncate mb-1" title="Aujourd'hui"
                                            style="font-size: 1rem;">
                                            Aujourd'hui
                                        </h5>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary text-white"
                                                style="width: 32px; height: 32px; font-size: 1.25rem;">
                                                <i class="bi bi-calendar-date-fill"></i>
                                            </div>
                                            <div class="ps-2">
                                                <h6 class="mb-0" style="font-size: 0.9rem;">{{ $count_today ?? '0' }}</h6>
                                            </div>
                                        </div>
                                        <a href="#"
                                            class="btn btn-outline-primary btn-sm w-100 d-flex align-items-center justify-content-center py-1"
                                            style="font-size: 0.85rem; gap: 6px;">
                                            Voir plus <i class="bi bi-arrow-right-short"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- Sales Card -->
                            @foreach ($groupes as $statut => $items)
                            <div class="col-12 col-md-4 col-lg-2 col-sm-12 col-xs-12 col-xxl-2">
                                <div class="card info-card sales-card shadow-sm" style="max-width: 220px;">
                                    <div class="card-body p-2">
                                        <h5 class="card-title text-truncate mb-1" title="{{ $statut }}"
                                            style="font-size: 1rem;">
                                            {{ $statut }}
                                        </h5>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary text-white"
                                                style="width: 32px; height: 32px; font-size: 1.25rem;">
                                                <i class="bi bi-people"></i>
                                            </div>
                                            <div class="ps-2">
                                                <h6 class="mb-0" style="font-size: 0.9rem;">
                                                    {{ number_format($items->count(), 0, '', ' ') }}</h6>
                                            </div>
                                        </div>
                                        <a href="{{ route('formations.parType', ['libelle' => $statut]) }}" target="_blank"
                                            class="btn btn-outline-primary btn-sm w-100 d-flex align-items-center justify-content-center py-1"
                                            style="font-size: 0.85rem; gap: 6px;">
                                            Voir plus <i class="bi bi-arrow-right-short"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                @if ($message = Session::get('status'))
                    <div class="alert alert-success bg-success text-light border-0 alert-dismissible fade show" role="alert">
                        <strong>{{ $message }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($message = Session::get('danger'))
                    <div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                        <strong>{{ $message }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    @foreach ($errors->all() as $error)
                        <div class="alert alert-danger bg-danger text-light border-0 alert-dismissible fade show" role="alert">
                            {{ $error }}
                        </div>
                    @endforeach
                @endif

                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped align-middle">
                                <thead class="table-primary">
                                    <tr>
                                        <th style="width: 50px;">N°</th>
                                        <th>Années</th>
                                        <th class="text-center">Effectifs</th>
                                        <th width="10%" class="text-center">Actions</th>
                                    </tr>
                                </thead>

                                <tbody id="missions-container">
                                    @foreach ($groupes as $items)
                                        <tr>
                                            <td>
                                                {{ ($groupes->currentPage() - 1) * $groupes->perPage() + $loop->iteration }}
                                            </td>
                                            <td>{{ $items->annee }}</td>
                                            <td class="text-center">
                                                {{ number_format($items->total, 0, '', ' ') }}
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('formations.parAnnee', ['annee' => $items->annee]) }}"
                                                    class="btn btn-sm btn-outline-primary">
                                                    Voir plus
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Bouton Load More --}}
                        @if ($groupes->hasMorePages())
                            <div class="text-center mt-3">
                                <a href="{{ $groupes->nextPageUrl() }}" id="loadMoreBtn" class="btn btn-info btn-sm">
                                    Voir plus
                                </a>
                            </div>
                        @endif

                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        {{-- <div class="pt-0">
                            <button type="button" class="btn btn-primary float-end btn-rounded" data-bs-toggle="modal"
                                data-bs-target="#AddFormationModal">
                                <i class="bi bi-folder-plus" title="Ajouter"></i>
                            </button>
                        </div> --}}
                        {{-- <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0">{{ $title }}</h5>

                            @can('formation-create')
                            <div class="d-flex align-items-center gap-2">
                                <!-- Bouton Ajouter -->
                                <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#AddFormationModal" title="Ajouter une formation">
                                    Ajouter
                                </a>

                                <!-- Menu déroulant -->
                                <div class="dropdown">
                                    <a href="#" class="btn btn-sm btn-light" data-bs-toggle="dropdown" title="Options">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                data-bs-target="#generate_rapportFormation">
                                                <i class="bi bi-file-earmark-text"></i> Générer suivi-convention
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            @endcan
                            @can('suivi-formation')
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                    data-bs-target="#generate_rapportFormation">
                                    <i class="bi bi-file-earmark-text"></i> Générer suivi-convention
                                </button>
                            </div>
                            @endcan
                        </div> --}}

                        <div class="pt-1">
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

                                {{-- Titre à gauche --}}
                                <div class="d-flex align-items-center gap-2">
                                    <h6 class="mb-0 text-muted fw-semibold text-uppercase">
                                        Liste des formations
                                    </h6>
                                </div>

                                <div class="d-flex align-items-center gap-2 text-info fw-semibold">
                                    <i class="bi bi-list-ul me-1"></i>
                                    <span>
                                        Affichage :
                                        <span class="text-dark">{{ $totalAffichees }}</span>
                                        sur
                                        <span class="text-dark">{{ $total }}</span> demandes
                                    </span>
                                </div>

                                {{-- Boutons à droite --}}
                                @can('formation-create')
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#AddFormationModal" title="Ajouter une formation">
                                            Ajouter
                                        </a>
                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="modal"
                                            data-bs-target="#generate_rapport">
                                            Rechercher avancée
                                        </button>
                                        @can('suivi-convention')
                                            <div class="dropdown">
                                                <a href="#" class="btn btn-sm btn-light" data-bs-toggle="dropdown" title="Options">
                                                    <i class="bi bi-three-dots-vertical"></i>
                                                </a>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                            data-bs-target="#generate_rapportFormation">
                                                            <i class="bi bi-file-earmark-text"></i> Suivi-convention
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                            data-bs-target="#rapportAdmis">
                                                            <i class="bi bi-mortarboard"></i> Admis par formation
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        @endcan
                                    </div>
                                @endcan

                            </div>
                        </div>
                        @if ($formations->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table datatables table-bordered table-hover align-middle justify-content-center"
                                    id="table-formations">
                                    <thead class="table-success text-center">
                                        <tr>
                                            <th width='6%' class="text-center">Code</th>
                                            <th width='8%' class="text-center">Conv.</th>
                                            {{-- <th width='15%'>Type demande</th> --}}
                                            {{-- <th width='15%'>Localité</th> --}}
                                            <th width='25%'>Bénéficiaires</th>
                                            <th>Modules</th>
                                            <th>Qualif.</th>
                                            <th>Opérateurs</th>
                                            <th width='5%' class="text-center">Statut</th>
                                            @can('formation-show')
                                                <th width='3%'><i class="bi bi-gear"></i>Actions</th>
                                            @endcan
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($formations as $formation)
                                            <tr>
                                                <td style="text-align: center">{{ $formation?->code }}</td>
                                                <td style="text-align: center">{{ $formation?->numero_convention }}</td>
                                                {{-- <td>{{ $formation->types_formation->name ?? 'Non spécifié' }}</td> --}}
                                                {{-- <td>{{ $formation->departement->region->nom ?? 'Non spécifié' }}</td> --}}
                                                <td>{{ $formation?->name ?? ' ' }}</td>
                                                {{-- <td>
                                                    <span
                                                        class="{{ $formation->module->name ?? ($formation->collectivemodule->module ?? 'Aucun') }}">
                                                        {{ $formation->module->name ?? ($formation->collectivemodule->module ??
                                                        'Aucun') }}
                                                    </span>
                                                </td> --}}
                                                <td>
                                                    {{ $formation?->module?->name ?? ($formation?->collectivemodule?->module ?? '') }}
                                                </td>
                                                {{-- <td>{{ $formation->type_certification }}</td> --}}
                                                <td>{{ $formation?->titre ?? $formation?->referentiel?->titre }}</td>
                                                {{-- <td>
                                                    {{ $formation?->operateur?->user?->display_operateur ?? ' ' }}
                                                </td> --}}
                                                <td class="text-center">
                                                    @if ($formation?->operateur?->user?->display_operateur)
                                                        <i class="bi bi-check-circle-fill text-success"
                                                            title="{{ $formation->operateur->user->display_operateur }}"></i>
                                                    @else
                                                        <span class="text-muted fst-italic">Aucun</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <a><span class="{{ $formation->statut }}">{{ $formation->statut }}</span></a>
                                                </td>
                                                @can('formation-show')
                                                    <td>
                                                        <div class="d-flex align-items-center gap-2">
                                                            <!-- Bouton Voir détails -->
                                                            <a href="{{ route('formations.show', $formation) }}"
                                                                class="btn btn-primary btn-sm" title="Voir les détails">
                                                                <i class="bi bi-eye"></i>
                                                            </a>

                                                            <!-- Menu déroulant d'actions -->
                                                            <div class="dropdown">
                                                                <a href="#" class="btn btn-sm btn-light" data-bs-toggle="dropdown"
                                                                    aria-expanded="false" title="Plus d'actions">
                                                                    <i class="bi bi-three-dots-vertical"></i>
                                                                </a>
                                                                <ul class="dropdown-menu dropdown-menu-end">
                                                                    @can('formation-update')
                                                                        <li>
                                                                            <a href="{{ route('formations.edit', $formation) }}"
                                                                                class="dropdown-item">
                                                                                <i class="bi bi-pencil"></i> Modifier
                                                                            </a>
                                                                        </li>
                                                                    @endcan
                                                                    @can('formation-delete')
                                                                        <li>
                                                                            <form action="{{ route('formations.destroy', $formation) }}"
                                                                                method="POST" class="dropdown-item show_confirm">
                                                                                @csrf
                                                                                @method('DELETE')
                                                                                <button type="submit" class="dropdown-item text-danger">
                                                                                    <i class="bi bi-trash"></i> Supprimer
                                                                                </button>
                                                                            </form>
                                                                        </li>
                                                                    @endcan
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </td>
                                                @endcan
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info">Aucune formation créée pour l'instant !</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12 col-md-12 d-flex flex-column align-items-center justify-content-center">
            <div class="modal fade" id="AddFormationModal" tabindex="-1">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <form method="post" action="{{ route('formations.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="card-header text-center bg-gradient-default">
                                <h1 class="h4 text-black mb-0">CRÉER FORMATION</h1>
                            </div>
                            <input type="hidden" name="ingenieur" value="null">
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-12 col-md-12 col-lg-12 col-sm-12 col-xs-12 col-xxl-12">
                                        <label for="intitule" class="form-label">Intitulé<span
                                                class="text-danger mx-1">*</span></label>
                                        <textarea name="intitule" id="intitule" rows="1"
                                            class="form-control form-control-sm @error('intitule') is-invalid @enderror"
                                            placeholder="ex : Technique de coupe-couture">{{ old('intitule') }}</textarea>
                                        @error('intitule')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="col-12 col-md-12 col-lg-8 col-sm-12 col-xs-12 col-xxl-12">
                                        <label for="name" class="form-label">Bénéficiaires<span
                                                class="text-danger mx-1">*</span></label>
                                        <textarea name="name" id="name" rows="1"
                                            class="form-control form-control-sm @error('name') is-invalid @enderror"
                                            placeholder="Bénéficiaires">{{ old('name') }}</textarea>
                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="annee" class="form-label">Année<span
                                                class="text-danger mx-1">*</span></label>
                                        <div class="input-group has-validation">
                                            <input type="number" min="2024" max="2080" name="annee"
                                                value="{{ old('annee') }}"
                                                class="form-control form-control-sm @error('annee') is-invalid @enderror"
                                                id="annee" placeholder="annee">
                                            @error('annee')
                                                <span class="invalid-feedback" role="alert">
                                                    <div>{{ $message }}</div>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="departement" class="form-label">Département<span
                                                class="text-danger mx-1">*</span></label>
                                        <select name="departement"
                                            class="form-select  @error('departement') is-invalid @enderror"
                                            aria-label="Select" id="select-field-departement-modal"
                                            data-placeholder="Choisir département">
                                            <option value="{{ old('departement') }}">
                                                {{ old('departement') }}
                                            </option>
                                            @foreach ($departements as $departement)
                                                <option value="{{ $departement->nom }}">
                                                    {{ $departement->nom }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('departement')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="lieu" class="form-label">Lieu formation<span
                                                class="text-danger mx-1">*</span></label>
                                        <input type="text" name="lieu" value="{{ old('lieu') }}"
                                            class="form-control form-control-sm @error('lieu') is-invalid @enderror"
                                            id="lieu" placeholder="Lieu formation">
                                        @error('lieu')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="types_formation" class="form-label">Type demande<span
                                                class="text-danger mx-1">*</span></label>
                                        <select name="types_formation"
                                            class="form-select  @error('types_formation') is-invalid @enderror"
                                            aria-label="Select" id="select-field-types_formation"
                                            data-placeholder="Choisir type formation">
                                            <option value="{{ old('types_formation') }}">
                                                {{ old('types_formation') }}
                                            </option>
                                            @foreach ($types_formations as $types_formation)
                                                <option value="{{ $types_formation->name }}">
                                                    {{ $types_formation->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('types_formation')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="type_certification" class="form-label">Type certification<span
                                                class="text-danger mx-1">*</span></label>
                                        <select name="type_certification"
                                            class="form-select  @error('type_certification') is-invalid @enderror"
                                            aria-label="Select" id="select-field-type_certification"
                                            data-placeholder="Choisir niveau de qualification">
                                            <option value="{{ old('type_certification') }}">
                                                {{ old('type_certification') }}
                                            </option>
                                            <option value="Titre de qualification">
                                                Titre de qualification
                                            </option>
                                            <option value="Attestation">
                                                Attestation
                                            </option>
                                        </select>
                                        @error('type_certification')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="date_debut" class="form-label">Date début</label>
                                        <input type="date" name="date_debut" value="{{ old('date_debut') }}"
                                            class="datepicker form-control form-control-sm @error('date_debut') is-invalid @enderror"
                                            id="date_debut" placeholder="jj/mm/aaaa">
                                        @error('date_debut')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="date_fin" class="form-label">Date fin</label>
                                        <input type="date" name="date_fin" value="{{ old('date_fin') }}"
                                            class="datepicker form-control form-control-sm @error('date_fin') is-invalid @enderror"
                                            id="date_fin" placeholder="jj/mm/aaaa">
                                        @error('date_fin')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="prevue_h" class="form-label">Effectif prévu homme</label>
                                        <input type="number" name="prevue_h" min="0" max="25" value="{{ old('prevue_h') }}"
                                            class="form-control form-control-sm @error('prevue_h') is-invalid @enderror"
                                            id="prevue_h" placeholder="Effectif homme">
                                        @error('prevue_h')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="prevue_f" class="form-label">Effectif prévu femme</label>
                                        <input type="number" name="prevue_f" min="0" max="25" value="{{ old('prevue_f') }}"
                                            class="form-control form-control-sm @error('prevue_f') is-invalid @enderror"
                                            id="prevue_f" placeholder="Effectif femme">
                                        @error('prevue_f')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="frais_operateurs" class="form-label">Frais opérateur</label>
                                        <input type="number" name="frais_operateurs" min="0" step="0.001"
                                            value="{{ old('frais_operateurs') }}"
                                            class="form-control form-control-sm @error('frais_operateurs') is-invalid @enderror"
                                            id="frais_operateurs" placeholder="Frais opérateur">
                                        @error('frais_operateurs')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="frais_add" class="form-label">Frais additionels</label>
                                        <input type="number" name="frais_add" min="0" step="0.001"
                                            value="{{ old('frais_add') }}"
                                            class="form-control form-control-sm @error('frais_add') is-invalid @enderror"
                                            id="frais_add" placeholder="Frais additionels">
                                        @error('frais_add')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="autes_frais" class="form-label">Autres frais</label>
                                        <input type="number" name="autes_frais" min="0" step="0.001"
                                            value="{{ old('autes_frais') }}"
                                            class="form-control form-control-sm @error('autes_frais') is-invalid @enderror"
                                            id="autes_frais" placeholder="Autres frais">
                                        @error('autes_frais')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-12 col-md-12 col-lg-4 col-sm-12 col-xs-12 col-xxl-4">
                                        <label for="code" class="form-label">Code<span
                                                class="text-danger mx-1">*</span></label>
                                        <div class="input-group has-validation">
                                            <input type="text" name="code" value="{{ $numFormation ?? old('code') }}"
                                                class="form-control form-control-sm @error('code') is-invalid @enderror"
                                                id="code" placeholder="code">
                                            @error('code')
                                                <span class="invalid-feedback" role="alert">
                                                    <div>{{ $message }}</div>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                                <div class="modal-footer mt-5">
                                    <button type="button" class="btn btn-secondary btn-sm"
                                        data-bs-dismiss="modal">Fermer</button>
                                    <button type="submit" class="btn btn-primary btn-sm">Créer formation</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="generate_rapportFormation" tabindex="-1" role="dialog"
            aria-labelledby="generate_rapportFormationLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header text-white"
                        style="background: linear-gradient(135deg, #2c3e50 0%, #4a6fa5 100%);">
                        <h1 class="h5 mb-0">
                            <i class="bi bi-file-earmark-bar-graph me-2"></i>Générer un rapport
                        </h1>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Fermer"></button>
                    </div>

                    <form method="post" action="{{ route('formations.reports') }}">
                        @csrf
                        <div class="modal-body px-4 py-4">
                            <div class="row g-3">
                                <input type="hidden" name="ingenieur" value="null">
                                <div class="col-md-6">
                                    <label for="annee" class="form-label fw-semibold">
                                        Année <span class="text-danger">*</span>
                                    </label>
                                    <select name="annee"
                                        class="form-select form-select-sm @error('annee') is-invalid @enderror"
                                        id="select-field-formation-annee-rapport" data-placeholder="Choisir année">
                                        <option value="{{ old('annee') }}">{{ old('annee') }}</option>
                                        @foreach ($formations_annee as $anneeformation)
                                            <option value="{{ $anneeformation->annee }}">
                                                {{ $anneeformation->annee }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('annee')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="statut" class="form-label fw-semibold">
                                        Statut <span class="text-danger">*</span>
                                    </label>
                                    <select name="statut"
                                        class="form-select form-select-sm @error('statut') is-invalid @enderror"
                                        id="select-field-formation-region-rapport" data-placeholder="Choisir statut">
                                        <option value="{{ old('statut') }}">{{ old('statut') }}</option>
                                        <option value="Tous">Tous</option>
                                        @foreach ($formations_statut as $statutformation)
                                            <option value="{{ $statutformation->statut }}">
                                                {{ $statutformation->statut }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('statut')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="pole_id" class="form-label fw-semibold">
                                        Pôle <span class="text-danger">*</span>
                                    </label>
                                    <select name="pole_id"
                                        class="form-select form-select-sm @error('pole_id') is-invalid @enderror"
                                        id="select-field-formation-pole-rapport" data-placeholder="Choisir pôle">
                                        <option value="">-- Choisir un pôle --</option>
                                        <option value="Tous" {{ old('pole_id') == 'Tous' ? 'selected' : '' }}>
                                            Tous
                                        </option>
                                        @foreach ($poles as $pole)
                                            <option value="{{ $pole->id }}" {{ old('pole_id') == $pole->id ? 'selected' : '' }}>
                                                {{ $pole->name ?? $pole->code }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('pole_id')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        De <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="from_date"
                                        class="form-control form-control-sm @error('from_date') is-invalid @enderror from_date">
                                    @error('from_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        À <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="to_date"
                                        class="form-control form-control-sm @error('to_date') is-invalid @enderror to_date">
                                    @error('to_date')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <hr class="my-1">
                                </div>

                                <div class="col-md-6">
                                    <label for="age_limite_jeunes" class="form-label fw-semibold">
                                        Âge limite "jeunes" <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="age_limite_jeunes" min="1" max="99"
                                            value="{{ old('age_limite_jeunes', 35) }}"
                                            class="form-control @error('age_limite_jeunes') is-invalid @enderror"
                                            id="age_limite_jeunes">
                                        <span class="input-group-text">ans</span>
                                        @error('age_limite_jeunes')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <small class="text-muted">Par défaut : 35 ans</small>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">
                                Fermer
                            </button>
                            <button type="submit" class="btn btn-primary btn-sm submit_rapport">
                                <i class="bi bi-download me-1"></i>Générer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="rapportAdmis" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header text-white"
                        style="background: linear-gradient(135deg, #2c3e50 0%, #4a6fa5 100%);">
                        <h1 class="h5 mb-0"><i class="bi bi-mortarboard me-2"></i>Admis par formation</h1>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Fermer"></button>
                    </div>

                    <form method="post" action="{{ route('formations.reports.admis') }}">
                        @csrf
                        <div class="modal-body px-4 py-4">
                            @if ($errors->admis->any())
                                <div class="alert alert-danger small">
                                    @foreach ($errors->admis->all() as $message)
                                        <div>{{ $message }}</div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Année de formation</label>
                                    <select name="annee" class="form-select form-select-sm">
                                        <option value="">-- Choisir --</option>
                                        @foreach ($formations_annee as $a)
                                            <option value="{{ $a->annee }}" @selected(old('annee') == $a->annee)>{{ $a->annee }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Statut</label>
                                    <select name="statut" class="form-select form-select-sm">
                                        <option value="Tous">Tous</option>
                                        @foreach ($formations_statut as $s)
                                            <option value="{{ $s->statut }}" @selected(old('statut') == $s->statut)>
                                                {{ $s->statut }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Pôle</label>
                                    <select name="pole_id" class="form-select form-select-sm">
                                        <option value="Tous">Tous</option>
                                        @foreach ($poles as $pole)
                                            <option value="{{ $pole->id }}" @selected(old('pole_id') == $pole->id)>
                                                {{ $pole->name ?? $pole->code }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Évaluation du</label>
                                    <input type="date" name="eval_from" value="{{ old('eval_from') }}"
                                        class="form-control form-control-sm">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">au</label>
                                    <input type="date" name="eval_to" value="{{ old('eval_to') }}"
                                        class="form-control form-control-sm">
                                </div>
                                <small class="text-muted">Indiquez une année, une période d'évaluation, ou les deux.</small>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="button" class="btn btn-outline-secondary btn-sm"
                                data-bs-dismiss="modal">Fermer</button>
                            <button type="submit" class="btn btn-primary btn-sm"><i
                                    class="bi bi-download me-1"></i>Générer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if ($errors->admis->any())
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    new bootstrap.Modal(document.getElementById('rapportAdmis')).show();
                });
            </script>
        @endif

        {{-- RECHERCHE AVANCEE --}}
        <div class="modal fade" id="generate_rapport" tabindex="-1" role="dialog" aria-labelledby="generate_rapportLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog modal-lg">
                <div class="modal-content border-0 shadow-lg rounded-4">
                    <div class="modal-header text-white"
                        style="background: linear-gradient(135deg, #2c3e50 0%, #4a6fa5 100%);">
                        <h1 class="h5 mb-0">
                            <i class="bi bi-search me-2"></i>Rechercher une formation
                        </h1>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Fermer"></button>
                    </div>

                    <form method="post" action="{{ route('formations.report') }}">
                        @csrf
                        <div class="modal-body p-4">
                            <div class="row g-3">

                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" name="code" value="{{ old('code') }}"
                                            class="form-control @error('code') is-invalid @enderror" id="code"
                                            placeholder="Code">
                                        <label for="code"><i class="bi bi-hash me-1"></i>Code</label>
                                        @error('code')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" name="intitule" value="{{ old('intitule') }}"
                                            class="form-control @error('intitule') is-invalid @enderror" id="intitule"
                                            placeholder="Intitulé">
                                        <label for="intitule"><i class="bi bi-card-text me-1"></i>Intitulé</label>
                                        @error('intitule')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" name="name" value="{{ old('name') }}"
                                            class="form-control @error('name') is-invalid @enderror" id="name"
                                            placeholder="Bénéficiaires">
                                        <label for="name"><i class="bi bi-person me-1"></i>Bénéficiaires</label>
                                        @error('name')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" name="numero_convention" value="{{ old('numero_convention') }}"
                                            class="form-control @error('numero_convention') is-invalid @enderror"
                                            id="numero_convention" placeholder="Numéro convention">
                                        <label for="numero_convention"><i class="bi bi-hash me-1"></i>Numéro
                                            convention</label>
                                        @error('numero_convention')
                                            <span class="invalid-feedback" role="alert">
                                                <div>{{ $message }}</div>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                {{-- <div class="col-12">
                                    <div class="form-floating">
                                        <input type="text" name="operateur" value="{{ old('operateur') }}"
                                            class="form-control @error('operateur') is-invalid @enderror" id="operateur"
                                            placeholder="Opérateurs">
                                        <label for="operateur"><i class="bi bi-diagram-3 me-1"></i>Opérateurs</label>
                                        @error('operateur')
                                        <span class="invalid-feedback" role="alert">
                                            <div>{{ $message }}</div>
                                        </span>
                                        @enderror
                                    </div>
                                </div> --}}

                            </div>
                        </div>

                        <div class="modal-footer border-0 pt-0 pb-4 px-4">
                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">
                                <i class="bi bi-x-lg me-1"></i>Fermer
                            </button>
                            <button type="submit" class="btn btn-primary rounded-pill px-4 submit_rapport">
                                <i class="bi bi-search me-1"></i>Rechercher
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection
@push('scripts')
    <script>
        new DataTable('#table-formations', {
            ordering: false,
            layout: {
                topStart: {
                    buttons: ['excel', 'pdf', 'print'],
                }
            },
            language: {
                "sProcessing": "Traitement en cours...",
                "sSearch": "Rechercher&nbsp;:",
                "sLengthMenu": "Afficher _MENU_ &eacute;l&eacute;ments",
                "sInfo": "Affichage de l'&eacute;l&eacute;ment _START_ &agrave; _END_ sur _TOTAL_ &eacute;l&eacute;ments",
                "sInfoEmpty": "Affichage de l'&eacute;l&eacute;ment 0 &agrave; 0 sur 0 &eacute;l&eacute;ment",
                "sInfoFiltered": "(filtr&eacute; de _MAX_ &eacute;l&eacute;ments au total)",
                "sInfoPostFix": "",
                "sLoadingRecords": "Chargement en cours...",
                "sZeroRecords": "Aucun &eacute;l&eacute;ment &agrave; afficher",
                "sEmptyTable": "Aucune donn&eacute;e disponible dans le tableau",
                "oPaginate": {
                    "sFirst": "Premier",
                    "sPrevious": "Pr&eacute;c&eacute;dent",
                    "sNext": "Suivant",
                    "sLast": "Dernier"
                },
                "oAria": {
                    "sSortAscending": ": activer pour trier la colonne par ordre croissant",
                    "sSortDescending": ": activer pour trier la colonne par ordre d&eacute;croissant"
                },
                "select": {
                    "rows": {
                        _: "%d lignes sÃ©lÃ©ctionnÃ©es",
                        0: "Aucune ligne sÃ©lÃ©ctionnÃ©e",
                        1: "1 ligne sÃ©lÃ©ctionnÃ©e"
                    }
                }
            }
        });
        document.addEventListener('DOMContentLoaded', function () {

            const loadMoreBtn = document.getElementById('loadMoreBtn');
            const missionsContainer = document.getElementById('missions-container');

            if (!loadMoreBtn) return;

            loadMoreBtn.addEventListener('click', function (e) {
                e.preventDefault();

                fetch(this.href)
                    .then(res => res.text())
                    .then(html => {

                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');

                        const newRows = doc.querySelectorAll('#missions-container tr');

                        newRows.forEach(row => {
                            missionsContainer.appendChild(row);
                        });

                        const newBtn = doc.getElementById('loadMoreBtn');

                        if (newBtn) {
                            this.href = newBtn.href;
                        } else {
                            this.remove();
                        }
                    })
                    .catch(err => console.error('Erreur chargement :', err));
            });
        });
    </script>
@endpush
