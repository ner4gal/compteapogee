@extends('layouts.app')

@section('title', "Modifier la demande d'insertion de résultats (par module)")

@section('page_header')
    @include('partials.edit-page-header', ['route' => 'insertion.module.form', 'date' => $demand->date_demande])
@endsection

@php
    $semestres = collect(range(1, 6))->map(fn ($i) => ['value' => (string) $i, 'title' => "Semestre $i"])->all();
@endphp

@section('content')
    <div class="uit-container">
        <div class="uit-callout uit-callout-info" role="note">
            <i class="fa fa-circle-info" aria-hidden="true"></i>
            <div>Statut actuel : <x-status-badge :status="$demand->statut" /></div>
        </div>

        <form id="pdfForm" method="POST" action="{{ route('insertion.module.update', $demand->id) }}" novalidate data-uit-form>
            @csrf
            @method('PUT')
            <x-form.required-note />

            <x-form.section step="1" title="Établissement & demande" description="Qui fait la demande, de quel type et pour quelle année.">
                <div class="row g-4">
                    <x-form.etablissement :value="$demand->etablissement" />
                    <x-form.date :value="$demand->date_demande->format('Y-m-d')" />
                    <x-form.choices name="nrtDM" legend="Nature de la demande" :value="$demand->nature_demande" :options="[
                        ['id' => 'modificationNotes', 'value' => 'Modification de notes', 'title' => 'Modification de notes', 'help' => 'Corriger des notes déjà saisies dans APOGEE.'],
                        ['id' => 'insertionNotes', 'value' => 'Insertion de notes', 'title' => 'Insertion de notes', 'help' => 'Saisir des notes absentes d\'APOGEE.'],
                    ]" />
                    <x-form.years name="AnneeCon" :from="2022" :to="2025" :value="$demand->annee_inscription" />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Module" description="Le module concerné et ses responsables.">
                <div class="row g-4">
                    <x-form.select name="typ" label="Cycle" :options="config('demandes.cycles')" :value="$demand->cycle" placeholder="Choisir un cycle…" />
                    <x-form.input name="flr" label="Filière" :value="$demand->filiere" help="Intitulé de la filière tel qu'il apparaît dans APOGEE." />
                    <x-form.input name="module" label="Nom du module" col="col-12" :value="$demand->module_nom" help="Intitulé du module tel qu'il apparaît dans APOGEE." />
                    <x-form.choices name="Semestre" legend="Semestre" compact :value="$demand->Semestre" :options="$semestres" />
                    <x-form.input name="ResP" label="Responsable du module" :value="$demand->responsable_module" />
                    <x-form.input name="Cordi" label="Coordinateur de la filière" :value="$demand->coordinateur_filiere" />
                </div>
            </x-form.section>

            <x-form.section step="3" title="Étudiants" description="Un étudiant par ligne, avec la note actuelle et la note à enregistrer.">
                <x-form.rows name="students" paste duplicate="apogee" :rows="(array) $demand->students" :columns="[
                    'apogee' => ['label' => 'N° Apogée', 'placeholder' => '20231456', 'inputmode' => 'numeric', 'example' => ['20231456', '20231789']],
                    'name' => ['label' => 'Nom & Prénom', 'placeholder' => 'Nom et prénom', 'width' => '2fr', 'min' => '9rem', 'example' => ['Benali Youssef', 'El Amrani Salma']],
                    'session' => ['label' => 'Session', 'placeholder' => 'Normale', 'min' => '6rem', 'example' => ['Normale', 'Rattrapage']],
                    'note_initiale' => ['label' => 'Note initiale', 'placeholder' => '08,50', 'inputmode' => 'decimal', 'min' => '5.5rem', 'example' => ['08,50', '09,00']],
                    'note_corrigee' => ['label' => 'Note corrigée', 'placeholder' => '12,00', 'inputmode' => 'decimal', 'min' => '5.5rem', 'example' => ['12,00', '10,00']],
                ]" />
            </x-form.section>

            <x-form.section step="4" title="Justification" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="raso" label="Raison du retard" :value="$demand->raison_retard"
                    help="Expliquez pourquoi les notes n'ont pas été saisies ou corrigées dans les délais." />
            </x-form.section>

            <x-form.actionbar label="Enregistrer et voir le PDF" hint="Les modifications sont enregistrées à la génération du PDF." />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_resultat_module_modifiee_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
