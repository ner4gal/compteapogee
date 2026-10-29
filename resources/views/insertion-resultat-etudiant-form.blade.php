@extends('layouts.app')

@section('title', "Demande d'insertion ou modification d'un résultat des années antérieures sur le système APOGEE (Par Étudiant)")

@section('page_header')
    @include('partials.page-header')
@endsection

@php
    $semestres = collect(range(1, 6))->map(fn ($i) => ['value' => "semestre $i", 'title' => "Semestre $i"])->all();
@endphp

@section('content')
    <div class="uit-container">
        <form id="pdfForm" method="POST" action="{{ route('resultat.etudiant.store') }}" novalidate data-uit-form>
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

            <x-form.section step="2" title="Étudiant" description="L'étudiant concerné par les notes.">
                <div class="row g-4">
                    <x-form.input name="NomPrenom" label="Nom & Prénom" placeholder="Ex. : Benali Youssef" />
                    <x-form.input name="NumApogee" label="Numéro APOGEE" placeholder="Ex. : 20231456" inputmode="numeric" />
                    <x-form.select name="typ" label="Cycle" :options="config('demandes.cycles')" placeholder="Choisir un cycle…" />
                    <x-form.input name="flr" label="Filière" placeholder="Ex. : Sciences Mathématiques et Informatique"
                        help="Intitulé de la filière tel qu'il apparaît dans APOGEE." />
                    <x-form.choices name="Semestre" legend="Semestre" compact :options="$semestres" />
                </div>
            </x-form.section>

            <x-form.section step="3" title="Modules" description="Un module par ligne : la note actuelle et la note à enregistrer.">
                <x-form.rows name="modules" one="module" many="modules" of="du module" remove-label="le module" add-label="Ajouter un module"
                    list-label="Liste des modules" :columns="[
                        'M' => ['label' => 'Module', 'placeholder' => 'Nom du module', 'width' => '2fr', 'min' => '10rem'],
                        'S' => ['label' => 'Session', 'placeholder' => 'Ex. : Normale'],
                        'NI' => ['label' => 'Note initiale', 'placeholder' => 'Ex. : 08,50', 'inputmode' => 'decimal'],
                        'NC' => ['label' => 'Note corrigée', 'placeholder' => 'Ex. : 12,00', 'inputmode' => 'decimal'],
                    ]" />
            </x-form.section>

            <x-form.section step="4" title="Justification" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="raison" label="Raison du retard d'insertion ou de correction des notes"
                    placeholder="Ex. : Erreur de report de la note lors de la délibération, constatée après la clôture de la saisie."
                    help="Expliquez pourquoi les notes n'ont pas été saisies ou corrigées dans les délais." />
            </x-form.section>

            <x-form.actionbar />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_resultat_etudiant_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
