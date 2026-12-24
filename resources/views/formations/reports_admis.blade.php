@extends('layout.user-layout')
@section('title', $title)
@section('space-work')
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
                                    <td>{{ $formation->module?->domaine?->name ?? $formation->collectivemodule?->moduleRelation?->domaine?->name ?? $formation->collectivemodule?->domaine }}</td>
                                    <td>{{ $formation->module?->name ?: $formation->collectivemodule?->module }}</td>
                                    <td>{{ $formation->types_formation?->name }}</td>
                                    <td>{{ $formation->name }}</td>
                                    <td>{{ $formation->date_debut?->format('d/m/Y') }}</td>
                                    <td>{{ $formation->date_fin?->format('d/m/Y') }}</td>
                                    <td>{{ $formation->date_pv ? \Carbon\Carbon::parse($formation->date_pv)->format('d/m/Y') : '' }}</td>
                                    <td>{{ $evalues }}</td>
                                    <td>{{ $h }}</td>
                                    <td>{{ $f }}</td>
                                    <td>{{ $h + $f }}</td>
                                    <td>{{ $evalues ? round(($h + $f) * 100 / $evalues, 1) . ' %' : '-' }}</td>
                                    <td>{{ $formation?->operateur?->user?->display_operateur }}</td>
                                    <td>{{ $formation?->onfpevaluateurs->map(fn ($e) => trim($e->name . ' ' . $e->lastname))->filter()->join(', ') }}</td>
                                    <td>{{ $formation?->statut }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="9">TOTAL</th>
                                <th></th><th></th><th></th><th></th><th></th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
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
                sLengthMenu: "Afficher _MENU_ éléments",
                sInfo: "Affichage de _START_ à _END_ sur _TOTAL_ éléments",
                sInfoEmpty: "Aucun élément",
                sInfoFiltered: "(filtré de _MAX_ éléments au total)",
                sZeroRecords: "Aucun élément à afficher",
                sEmptyTable: "Aucune formation trouvée",
                oPaginate: { sFirst: "Premier", sPrevious: "Précédent", sNext: "Suivant", sLast: "Dernier" }
            },
            // totaux recalculés selon la recherche
            footerCallback: function () {
                const api = this.api();
                const somme = i => api.column(i, { search: 'applied' }).data()
                    .toArray().reduce((total, v) => total + Number(v), 0);

                [9, 10, 11, 12].forEach(i => api.column(i).footer().textContent = somme(i));

                const evalues = somme(9);
                api.column(13).footer().textContent =
                    evalues ? (somme(12) * 100 / evalues).toFixed(1) + ' %' : '-';
            }
        });
    </script>
@endpush
