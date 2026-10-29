@extends('layouts.app')

@section('title', "Demande d'inscription administrative à une annèe antèrieure")

@section('page_header')
    @include('partials.page-header')
@endsection

@section('content')
    <div class="uit-container">
        <form id="pdfForm" action="{{ url('/inscription-annee-anterieure') }}" method="POST" target="_blank" novalidate data-uit-form>
            @csrf
            <x-form.required-note />

            <x-form.section step="1" title="Établissement & demande" description="Qui fait la demande, pour quelle formation et quelle année.">
                <div class="row g-4">
                    <x-form.etablissement />
                    <x-form.date />
                    <x-form.select name="typ" label="Cycle" :options="config('demandes.cycles')" placeholder="Choisir un cycle…" />
                    <x-form.input name="flr" label="Filière" placeholder="Ex. : Sciences Mathématiques et Informatique"
                        help="Intitulé de la filière tel qu'il apparaît dans APOGEE." />
                    <x-form.choices name="nrtDM" legend="Nature de la demande" :options="[
                        ['id' => 'nouvelleInscription', 'value' => 'Nouvelle inscription', 'title' => 'Nouvelle inscription', 'help' => 'Première inscription pour l\'année concernée.'],
                        ['id' => 'reinscription', 'value' => 'Réinscription', 'title' => 'Réinscription', 'help' => 'L\'étudiant était déjà inscrit l\'année précédente.'],
                        ['id' => 'modificationInscription', 'value' => 'Modification d\'une inscription', 'title' => 'Modification d\'une inscription', 'help' => 'Corriger une inscription déjà enregistrée.'],
                    ]" />
                    <x-form.years name="aneINS" :from="2022" :to="2026" />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Étudiants" description="Un étudiant par ligne : numéro APOGEE et nom complet.">
                <x-form.rows name="students" paste duplicate="apogee" :columns="[
                    'apogee' => ['label' => 'N° Apogée', 'placeholder' => 'Ex. : 20231456', 'inputmode' => 'numeric', 'width' => '1fr', 'example' => ['20231456', '20231789']],
                    'name' => ['label' => 'Nom & Prénom', 'placeholder' => 'Nom et prénom', 'width' => '2fr', 'min' => '10rem', 'example' => ['Benali Youssef', 'El Amrani Salma']],
                ]" />
            </x-form.section>

            <x-form.section step="3" title="Justification" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="mtf" label="Raison du retard"
                    placeholder="Ex. : Dossier reçu après la clôture des inscriptions suite à un retard de transmission du relevé de notes."
                    help="Expliquez brièvement pourquoi l'inscription n'a pas été faite dans les délais." />
            </x-form.section>

            <x-form.actionbar />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_inscription_annee_anterieure_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
