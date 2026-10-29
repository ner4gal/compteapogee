@extends('layouts.app')

@section('title', "Demande de suppression des notes de l'année antérieure (Par Étudiant)")

@section('page_header')
    @include('partials.page-header')
@endsection

@php
    $semestres = collect(range(1, 6))->map(fn ($i) => ['value' => "semestre $i", 'title' => "Semestre $i"])->all();
@endphp

@section('content')
    <div class="uit-container">
        <form id="pdfForm" method="POST" action="{{ route('suppression.note.etudiant.store') }}" novalidate data-uit-form>
            @csrf
            <x-form.required-note />

            <x-form.section step="1" title="Établissement & demande" description="Qui fait la demande et pour quelle année.">
                <div class="row g-4">
                    <x-form.etablissement />
                    <x-form.date />
                    <x-form.years name="AnneeCon" :from="2022" :to="2025" />
                    {{-- Only one possible nature: pre-selected, shown for clarity. --}}
                    <x-form.choices name="nrtDM" legend="Nature de la demande" value="Suppression des notes" :options="[
                        ['id' => 'suppressionNotes', 'value' => 'Suppression des notes', 'title' => 'Suppression des notes', 'help' => 'Retirer des notes enregistrées par erreur.'],
                    ]" col="col-md-6" />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Étudiant" description="L'étudiant dont les notes doivent être supprimées.">
                <div class="row g-4">
                    <x-form.input name="NomPrenom" label="Nom & Prénom" placeholder="Ex. : Benali Youssef" />
                    <x-form.input name="NumApogee" label="Numéro APOGEE" placeholder="Ex. : 20231456" inputmode="numeric" />
                    <x-form.select name="typ" label="Cycle" :options="config('demandes.cycles')" placeholder="Choisir un cycle…" />
                    <x-form.input name="flr" label="Filière" placeholder="Ex. : Sciences Mathématiques et Informatique"
                        help="Intitulé de la filière tel qu'il apparaît dans APOGEE." />
                    <x-form.choices name="Semestre" legend="Semestre" compact :options="$semestres" />
                </div>
            </x-form.section>

            <x-form.section step="3" title="Modules" description="Un module par ligne, avec la session et la note à supprimer.">
                <x-form.rows name="modules" one="module" many="modules" of="du module" remove-label="le module" add-label="Ajouter un module"
                    list-label="Liste des modules" :columns="[
                        'M' => ['label' => 'Module', 'placeholder' => 'Nom du module', 'width' => '2fr', 'min' => '10rem'],
                        'S' => ['label' => 'Session', 'placeholder' => 'Ex. : Normale'],
                        'NI' => ['label' => 'Note', 'placeholder' => 'Ex. : 08,50', 'inputmode' => 'decimal'],
                    ]" />
            </x-form.section>

            <x-form.section step="4" title="Justification" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="raison" label="Raison de la suppression des notes"
                    placeholder="Ex. : Note saisie par erreur pour un module non suivi par l'étudiant."
                    help="Expliquez pourquoi ces notes doivent être supprimées." />
            </x-form.section>

            <x-form.actionbar />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_suppression_notes_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
