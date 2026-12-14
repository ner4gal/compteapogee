@extends('layouts.app')

@section('title', "Demande d'inscription administrative à une année antérieure (Doctorat)")

@section('page_header')
    @include('partials.page-header')
@endsection

@php
    $premieresInscriptions = collect(range(2015, 2026))->map(fn ($y) => $y . '-' . ($y + 1))->all();
@endphp

@section('content')
    <div class="uit-container">
        <form id="pdfForm" method="POST" action="{{ route('doctorat.inscription.store') }}" novalidate data-uit-form>
            @csrf
            <x-form.required-note />

            <x-form.section step="1" title="Établissement & demande" description="Qui fait la demande, de quel type et pour quelle année.">
                <div class="row g-4">
                    <x-form.etablissement />
                    <x-form.date />
                    <x-form.input name="ced" label="CED" placeholder="Ex. : CED Sciences et Techniques"
                        help="Centre d'études doctorales de rattachement." />
                    <x-form.years name="aneINS" :from="2020" :to="2026" />
                    <x-form.choices name="nrtDM" legend="Nature de la demande" :options="[
                        ['id' => 'nouvelleInscription', 'value' => 'Nouvelle inscription', 'title' => 'Nouvelle inscription', 'help' => 'Première inscription pour l\'année concernée.'],
                        ['id' => 'reinscription', 'value' => 'Réinscription', 'title' => 'Réinscription', 'help' => 'Le doctorant était déjà inscrit l\'année précédente.'],
                        ['id' => 'modificationInscription', 'value' => 'Modification d\'une inscription', 'title' => 'Modification d\'une inscription', 'help' => 'Corriger une inscription déjà enregistrée.'],
                    ]" />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Doctorant · الباحث(ة)" description="Identité et coordonnées du doctorant.">
                <div class="row g-4">
                    <x-form.input name="nomPrenom" label="Nom & Prénom" placeholder="Ex. : Benali Youssef" />
                    <x-form.input name="NumApogee" label="N° Apogée" placeholder="Ex. : 20231456" inputmode="numeric" />
                    <x-form.input name="CIN" label="CIN" placeholder="Ex. : AB123456" />
                    <x-form.input name="CNE" label="CNE" placeholder="Ex. : R123456789" />
                    <x-form.input name="tel" type="tel" label="Numéro de téléphone" placeholder="Ex. : 06 12 34 56 78" inputmode="tel" />
                    <x-form.input name="email" type="email" label="Email institutionnel" placeholder="prenom.nom@uit.ac.ma" inputmode="email"
                        help="Adresse @uit.ac.ma de préférence." />
                    <x-form.select name="date1Ins" label="Année de la 1ère inscription" :options="$premieresInscriptions" placeholder="Choisir l'année…" />
                </div>
            </x-form.section>

            <x-form.section step="3" title="Thèse" description="Formation et encadrement du doctorant.">
                <div class="row g-4">
                    <x-form.input name="FormationDoctorale" label="Formation doctorale" placeholder="Ex. : Informatique et Mathématiques" />
                    <x-form.input name="StructureRecherche" label="Structure de recherche" placeholder="Ex. : Laboratoire de Recherche en Informatique" />
                    <x-form.input name="DirThese" label="Directeur de thèse" placeholder="Ex. : Pr. Alaoui Ahmed" />
                </div>
            </x-form.section>

            <x-form.section step="4" title="Justification" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="mtf" label="Raison du retard"
                    placeholder="Ex. : Dossier de réinscription déposé après la date limite en raison d'un séjour de recherche à l'étranger."
                    help="Expliquez pourquoi l'inscription n'a pas été faite dans les délais." />
            </x-form.section>

            <x-form.actionbar />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_inscription_doctorat_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
