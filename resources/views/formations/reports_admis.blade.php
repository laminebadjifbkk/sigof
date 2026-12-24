@extends('layout.user-layout')
@section('title', $title)
@section('space-work')
    @php
        $lignes = $formations->filter(fn($f) => !empty($f->code));
        $totEval = $lignes->sum(fn($f) => $f->evalues_ind + $f->evalues_col);
        $totH = $lignes->sum(fn($f) => $f->admis_ind_h + $f->admis_col_h);
        $totF = $lignes->sum(fn($f) => $f->admis_ind_f + $f->admis_col_f);
    @endphp
    <div class="pagetitle">
        <nav>
            <ol class="breadcrumb">
                @can('user-view')
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Accueil</a></li>
                @endcan
                <li class="breadcrumb-item">Tables</li>
                <li class="breadcrumb-item active">{{ $title }}</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">
                    <a href="{{ route('formations.index') }}" class="btn btn-success btn-sm" title="retour">
                        <i class="bi bi-arrow-counterclockwise"></i></a> | {{ $title }}
                </h5>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="row g-0 text-center py-3">
                        <div class="col-6 col-md-3 py-2">
                            <div class="fs-3 fw-bold">{{ $lignes->count() }}</div>
                            <div class="small text-muted">Formations</div>
                        </div>
                        <div class="col-6 col-md-3 py-2 border-start">
                            <div class="fs-3 fw-bold">{{ $totEval }}</div>
                            <div class="small text-muted">Évalués</div>
                        </div>
                        <div class="col-6 col-md-3 py-2 border-start">
                            <div class="fs-3 fw-bold text-success">{{ $totH + $totF }}</div>
                            <div class="small text-muted">Admis · {{ $totH }} H / {{ $totF }} F</div>
                        </div>
                        <div class="col-6 col-md-3 py-2 border-start">
                            <div class="fs-3 fw-bold text-primary">
                                {{ $totEval ? round(($totH + $totF) * 100 / $totEval, 1) . ' %' : '-' }}
                            </div>
                            <div class="small text-muted">Taux de réussite</div>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table datatables align-middle" id="table-admis">
                        <thead>
                            <tr>
                                <th>REGIONS</th>
                                <th>LIEUX</th>
                                <th>DOMAINES</th>
                                <th>MODULES</th>
                                <th>TYPE FORMATION</th>
                                <th>BENEFICIAIRES</th>
                                <th>DEBUT</th>
                                <th>FIN</th>
                                <th>DATE EVAL.</th>
                                <th>EVALUES</th>
                                <th>ADMIS H</th>
                                <th>ADMIS F</th>
                                <th>TOTAL ADMIS</th>
                                <th>TAUX</th>
                                <th>OPERATEUR</th>
                                <th>EVALUATEURS</th>
                                <th>STATUT</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($formations as $formation)
                                @continue(empty($formation->code))
                                @php
                                    $evalues = $formation->evalues_ind + $formation->evalues_col;
                                    $h = $formation->admis_ind_h + $formation->admis_col_h;
                                    $f = $formation->admis_ind_f + $formation->admis_col_f;
                                @endphp
                                <tr>
                                    <td>{{ $formation->departement?->region?->nom }}</td>
                                    <td>{{ $formation->lieu }}</td>
                                    <td>{{ $formation->module?->domaine?->name ?? $formation->collectivemodule?->moduleRelation?->domaine?->name ?? $formation->collectivemodule?->domaine }}
                                    </td>
                                    <td>{{ $formation->module?->name ?: $formation->collectivemodule?->module }}</td>
                                    <td>{{ $formation->types_formation?->name }}</td>
                                    <td>{{ $formation->name }}</td>
                                    <td>{{ $formation->date_debut?->format('d/m/Y') }}</td>
                                    <td>{{ $formation->date_fin?->format('d/m/Y') }}</td>
                                    <td>{{ $formation->date_pv ? \Carbon\Carbon::parse($formation->date_pv)->format('d/m/Y') : '' }}
                                    </td>
                                    <td>{{ $evalues }}</td>
                                    <td>{{ $h }}</td>
                                    <td>{{ $f }}</td>
                                    <td>{{ $h + $f }}</td>
                                    <td>{{ $evalues ? round(($h + $f) * 100 / $evalues, 1) . ' %' : '-' }}</td>
                                    <td>{{ $formation?->operateur?->user?->display_operateur }}</td>
                                    <td>{{ $formation?->onfpevaluateurs->map(fn($e) => trim($e->name . ' ' . $e->lastname))->filter()->join(', ') }}
                                    </td>
                                    <td>{{ $formation?->statut }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        {{-- <tfoot>
                            <tr>
                                <th colspan="9">TOTAL</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot> --}}
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('scripts')
    <script>
        new DataTable('#table-admis', {
            layout: { topStart: { buttons: ['csv', 'excel', 'print'] } },
            order: [[0, 'asc']],
            language: {
                sSearch: "Rechercher :",
                sZeroRecords: "Aucun élément à afficher",
                sEmptyTable: "Aucune formation trouvée"
            }
        });
    </script>
@endpush
