@extends('layouts.app')

@section('title', "Demande d'insertion ou modification d'un résultat des années antérieures (Par Module)")

@section('page_header')
    @include('partials.page-header')
@endsection

@php
    $semestres = collect(range(1, 6))->map(fn ($i) => ['value' => (string) $i, 'title' => "Semestre $i"])->all();
@endphp

@section('content')
    <div class="uit-container">
        <form id="pdfForm" method="POST" action="{{ route('insertion.module.pdf') }}" novalidate data-uit-form>
            @csrf
            <x-form.required-note />

            <x-form.section step="1" title="Établissement & demande" description="Qui fait la demande, de quel type et pour quelle année.">
                <div class="row g-4">
                    <x-form.etablissement />
                    <x-form.date />
                    <x-form.choices name="nrtDM" legend="Nature de la demande" :options="[
                        ['id' => 'modificationNotes', 'value' => 'Modification de notes', 'title' => 'Modification de notes', 'help' => 'Corriger des notes déjà saisies dans APOGEE.'],
                        ['id' => 'insertionNotes', 'value' => 'Insertion de notes', 'title' => 'Insertion de notes', 'help' => 'Saisir des notes absentes d\'APOGEE.'],
                    ]" />
                    <x-form.years name="AnneeCon" :from="2022" :to="2025" />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Module" description="Le module concerné et ses responsables.">
                <div class="row g-4">
                    <x-form.select name="typ" label="Cycle" :options="config('demandes.cycles')" placeholder="Choisir un cycle…" />
                    <x-form.input name="flr" label="Filière" placeholder="Ex. : Sciences Mathématiques et Informatique"
                        help="Intitulé de la filière tel qu'il apparaît dans APOGEE." />
                    <x-form.input name="module" label="Nom du module" col="col-12" placeholder="Ex. : Analyse 1"
                        help="Intitulé du module tel qu'il apparaît dans APOGEE." />
                    <x-form.choices name="Semestre" legend="Semestre" compact :options="$semestres" />
                    <x-form.input name="ResP" label="Responsable du module" placeholder="Ex. : Pr. Alaoui Ahmed" />
                    <x-form.input name="Cordi" label="Coordinateur de la filière" placeholder="Ex. : Pr. Bennani Sara" />
                </div>
            </x-form.section>

            <x-form.section step="3" title="Étudiants" description="Un étudiant par ligne, avec la note actuelle et la note à enregistrer.">
                <x-form.rows name="students" paste duplicate="apogee" :columns="[
                    'apogee' => ['label' => 'N° Apogée', 'placeholder' => '20231456', 'inputmode' => 'numeric', 'example' => ['20231456', '20231789']],
                    'name' => ['label' => 'Nom & Prénom', 'placeholder' => 'Nom et prénom', 'width' => '2fr', 'min' => '9rem', 'example' => ['Benali Youssef', 'El Amrani Salma']],
                    'session' => ['label' => 'Session', 'placeholder' => 'Normale', 'min' => '6rem', 'example' => ['Normale', 'Rattrapage']],
                    'note_initiale' => ['label' => 'Note initiale', 'placeholder' => '08,50', 'inputmode' => 'decimal', 'min' => '5.5rem', 'example' => ['08,50', '09,00']],
                    'note_corrigee' => ['label' => 'Note corrigée', 'placeholder' => '12,00', 'inputmode' => 'decimal', 'min' => '5.5rem', 'example' => ['12,00', '10,00']],
                ]" />
            </x-form.section>

            <x-form.section step="4" title="Justification" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="raso" label="Raison du retard"
                    placeholder="Ex. : Erreur de report des notes de la session normale, constatée après la clôture de la saisie."
                    help="Expliquez pourquoi les notes n'ont pas été saisies ou corrigées dans les délais." />
            </x-form.section>

            <x-form.actionbar />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_resultat_module_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
