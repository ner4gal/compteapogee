@extends('layouts.app')

@section('title', 'Accueil - Portail des Demandes Administratives')

@section('page_header')
    @include('partials.page-header', [
        'title' => 'Bonjour ' . (session('user_name') ?? auth()->user()->name),
        'description' => 'Créez une nouvelle demande ou suivez l\'avancement de vos demandes.',
        'icon' => 'fa-house',
        'wide' => true,
    ])
@endsection

@php
    // One list for every type of demand (newest first), with what to show for each type.
    $sources = [
        ['items' => $demandes, 'route' => 'inscription-annee-anterieure', 'show' => 'inscription-annee-anterieure.show',
            'detail' => fn ($d) => trim($d->filiere . ' · ' . count((array) $d->students) . ' étudiant(s)', ' ·')],
        ['items' => $demandeInscDoc, 'route' => 'doctorat.inscription.show', 'show' => null, 'detail' => fn ($d) => $d->nomPrenom],
        ['items' => $demandeAnluAnne, 'route' => 'annulation.inscription.form', 'show' => 'annulation.inscription.show',
            'detail' => fn ($d) => trim($d->filiere . ' · ' . count((array) $d->students) . ' étudiant(s)', ' ·')],
        ['items' => $demandesResultatEtudiant, 'route' => 'insertion.resultat.etudiant', 'show' => 'insertion.etudiant.show', 'detail' => fn ($d) => $d->NomPrenom],
        ['items' => $demandesReultatModul, 'route' => 'insertion.module.form', 'show' => 'insertion.resultat.module.show', 'detail' => fn ($d) => $d->module_nom],
        ['items' => $demandescalcul, 'route' => 'calcul.notes.show', 'show' => 'demande.calcul.show', 'detail' => fn ($d) => $d->NomPrenomETD],
        ['items' => $demandeSupp, 'route' => 'suppression.note.etudiant.form', 'show' => 'suppression.note.etudiant.show', 'detail' => fn ($d) => $d->NomPrenom],
        ['items' => $demandeVerrouillageCompteApogee, 'route' => 'verrouillage.compte.apogee.form', 'show' => null, 'detail' => fn ($d) => $d->username_apogee],
    ];
    $types = collect(config('demandes.categories'))->flatMap(fn ($c) => $c['items'])->keyBy('route');
    $statuts = config('demandes.statuts');

    $mesDemandes = collect($sources)->flatMap(fn ($source) => collect($source['items'])->map(fn ($d) => [
        'type' => $types[$source['route']],
        'detail' => \Illuminate\Support\Str::limit((string) $source['detail']($d), 70),
        'date' => $d->date_demande ?? $d->dateDM,
        'created' => $d->created_at,
        'statut' => $d->statut,
        'filter' => \Illuminate\Support\Str::slug($statuts[$d->statut]['label'] ?? $d->statut ?? 'inconnu'),
        'url' => $source['show'] ? route($source['show'], $d->id) : null,
    ]))->sortByDesc('created')->values();

    $filters = $mesDemandes->groupBy('filter')->map(fn ($group) => [
        'label' => $statuts[$group->first()['statut']]['label'] ?? $group->first()['statut'],
        'count' => $group->count(),
    ]);
@endphp

@section('content')
    <div class="uit-container uit-container-wide">

        {{-- Mon compte APOGEE --}}
        @if ($apogeeUser)
            <section class="uit-account" aria-labelledby="account-title">
                <div class="uit-account-main">
                    <span class="uit-icon-tile" aria-hidden="true"><i class="fa fa-id-badge"></i></span>
                    <div>
                        <h2 id="account-title" class="uit-account-title">Mon compte APOGEE</h2>
                        <p class="uit-account-meta">
                            {{ $apogeeUser->nom_utilisateur_apogee }} · {{ $apogeeUser->etablissement }}
                            @if ($apogeeUser->fonction) · {{ $apogeeUser->fonction }} @endif
                        </p>
                    </div>
                    <x-status-badge :status="$apogeeUser->acces_apogee_statut" class="ms-md-auto" />
                </div>
                <div class="uit-account-actions">
                    <a href="{{ route('apogee-user.pdf') }}" class="btn btn-light-outline btn-sm" target="_blank" rel="noopener">
                        <i class="fa fa-file-pdf me-1" aria-hidden="true"></i> Ma fiche (PDF)
                    </a>
                    <a href="{{ route('apogee.show', $apogeeUser->id) }}" class="btn btn-light-outline btn-sm">
                        <i class="fa fa-pen-to-square me-1" aria-hidden="true"></i> Modifier mon profil
                    </a>
                    <a href="{{ route('verrouillage.compte.apogee.form') }}" class="btn btn-light-outline btn-sm">
                        <i class="fa fa-lock me-1" aria-hidden="true"></i> Fermer mon compte
                    </a>
                </div>
                <details class="uit-account-details">
                    <summary>Voir mes centres et privilèges</summary>
                    <dl class="uit-dl">
                        <dt>Nom et prénom</dt><dd>{{ $apogeeUser->nom_prenom }}</dd>
                        <dt>Email</dt><dd>{{ $apogeeUser->email }}</dd>
                        <dt>Téléphone</dt><dd>{{ $apogeeUser->telephone ?: '—' }}</dd>
                        <dt>Adresse MAC</dt><dd>{{ $apogeeUser->mac_address ?: '—' }}</dd>
                        @foreach ([
                            'Centres de gestion' => $apogeeUser->centre_gestion,
                            'Centres de traitement' => $apogeeUser->centre_traitement,
                            "Centres d'inscription pédagogique" => $apogeeUser->centre_inscription_pedagogique,
                            "Centres d'incompatibilité" => $apogeeUser->centre_incompatibilite,
                            'Privilèges APOGEE' => $apogeeUser->privileges_apogee,
                        ] as $label => $values)
                            <dt>{{ $label }}</dt>
                            <dd>
                                @forelse ((array) $values as $value)
                                    <span class="uit-chip">{{ $value }}</span>
                                @empty
                                    —
                                @endforelse
                            </dd>
                        @endforeach
                        <dt>Responsable APOGÉE</dt><dd>{{ is_array($apogeeUser->responsable_apogee_access) ? implode(', ', $apogeeUser->responsable_apogee_access) : ($apogeeUser->responsable_apogee_access ?: '—') }}</dd>
                        <dt>Date de création</dt><dd>{{ optional($apogeeUser->created_at)->format('d/m/Y') }}</dd>
                    </dl>
                </details>
            </section>
        @else
            <div class="uit-callout uit-callout-info" role="note">
                <i class="fa fa-circle-info" aria-hidden="true"></i>
                <div>
                    <strong>Votre profil APOGEE n'est pas encore enregistré.</strong>
                    Complétez-le pour pouvoir faire des demandes.
                    <div class="mt-2"><a class="btn btn-primary btn-sm" href="{{ route('Profile') }}">Compléter mon profil</a></div>
                </div>
            </div>
        @endif

        {{-- Nouvelle demande --}}
        <section class="uit-block" aria-labelledby="new-title">
            <h2 class="uit-block-title" id="new-title">Nouvelle demande</h2>
            @include('partials.demandes-catalogue')
        </section>

        {{-- Mes demandes --}}
        <section class="uit-block" aria-labelledby="mine-title" data-demandes>
            <div class="uit-block-head">
                <h2 class="uit-block-title" id="mine-title">Mes demandes</h2>
                @if ($mesDemandes->isNotEmpty())
                    <div class="uit-filters" role="group" aria-label="Filtrer par statut">
                        <button type="button" class="uit-filter" data-filter="all" aria-pressed="true">Toutes <span>{{ $mesDemandes->count() }}</span></button>
                        @foreach ($filters as $key => $filter)
                            <button type="button" class="uit-filter" data-filter="{{ $key }}" aria-pressed="false">{{ $filter['label'] }} <span>{{ $filter['count'] }}</span></button>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($mesDemandes->isEmpty())
                <div class="uit-empty">
                    <span class="uit-pdf-state-icon" aria-hidden="true"><i class="fa fa-inbox"></i></span>
                    <h3>Aucune demande pour le moment</h3>
                    <p>Choisissez un type de demande ci-dessus, remplissez le formulaire puis téléchargez le PDF : la demande apparaîtra ici avec son statut.</p>
                </div>
            @else
                <div class="uit-table-wrap">
                    <table class="uit-table">
                        <caption class="visually-hidden">Mes demandes, de la plus récente à la plus ancienne</caption>
                        <thead>
                            <tr>
                                <th scope="col">Demande</th>
                                <th scope="col">Détail</th>
                                <th scope="col">Date</th>
                                <th scope="col">Statut</th>
                                <th scope="col"><span class="visually-hidden">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($mesDemandes as $row)
                                <tr data-status="{{ $row['filter'] }}">
                                    <td data-label="Demande">
                                        <span class="uit-table-type">
                                            <span class="uit-icon-tile uit-icon-tile-sm" aria-hidden="true"><i class="fa {{ $row['type']['icon'] }}"></i></span>
                                            {{ $row['type']['short'] }}
                                        </span>
                                    </td>
                                    <td data-label="Détail">{{ $row['detail'] ?: '—' }}</td>
                                    <td data-label="Date" class="text-nowrap">{{ optional($row['date'])->format('d/m/Y') ?? '—' }}</td>
                                    <td data-label="Statut"><x-status-badge :status="$row['statut']" /></td>
                                    <td class="text-md-end">
                                        @if ($row['url'])
                                            <a class="btn btn-light-outline btn-sm" href="{{ $row['url'] }}">
                                                <i class="fa fa-eye me-1" aria-hidden="true"></i> Voir / modifier<span class="visually-hidden"> : {{ $row['type']['short'] }} du {{ optional($row['date'])->format('d/m/Y') }}</span>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <p class="uit-empty-filter d-none" data-empty-filter role="status">Aucune demande avec ce statut.</p>
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        // Status filter for "Mes demandes".
        document.addEventListener('DOMContentLoaded', function () {
            var root = document.querySelector('[data-demandes]');
            if (!root) {
                return;
            }
            var buttons = root.querySelectorAll('[data-filter]');
            var rows = root.querySelectorAll('tr[data-status]');
            var empty = root.querySelector('[data-empty-filter]');
            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    var filter = button.dataset.filter;
                    var visible = 0;
                    buttons.forEach(function (b) { b.setAttribute('aria-pressed', String(b === button)); });
                    rows.forEach(function (row) {
                        var show = filter === 'all' || row.dataset.status === filter;
                        row.classList.toggle('d-none', !show);
                        visible += show ? 1 : 0;
                    });
                    if (empty) {
                        empty.classList.toggle('d-none', visible > 0);
                    }
                });
            });
        });
    </script>
@endpush
