@extends('layouts.app')

@section('title', "Modifier la demande d'insertion de résultats (par étudiant)")

@section('page_header')
    @include('partials.edit-page-header', ['route' => 'insertion.resultat.etudiant', 'date' => $demande->date_demande])
@endsection

@php
    $semestres = collect(range(1, 6))->map(fn ($i) => ['value' => "semestre $i", 'title' => "Semestre $i"])->all();
@endphp

@section('content')
    <div class="uit-container">
        <div class="uit-callout uit-callout-info" role="note">
            <i class="fa fa-circle-info" aria-hidden="true"></i>
            <div>Statut actuel : <x-status-badge :status="$demande->statut" /> Une demande modifiée repasse « En attente ».</div>
        </div>

        <form id="pdfForm" method="POST" action="{{ route('insertion.etudiant.update', $demande->id) }}" novalidate data-uit-form>
            @csrf
            @method('PUT')
            <x-form.required-note />

            <x-form.section step="1" title="Établissement & demande" description="Qui fait la demande, de quel type et pour quelle année.">
                <div class="row g-4">
                    <x-form.etablissement :value="$demande->etablissement" />
                    <x-form.date :value="$demande->date_demande->format('Y-m-d')" />
                    <x-form.choices name="nrtDM" legend="Nature de la demande" :value="$demande->nature_demande" :options="[
                        ['id' => 'modificationNotes', 'value' => 'Modification de notes', 'title' => 'Modification de notes', 'help' => 'Corriger des notes déjà saisies dans APOGEE.'],
                        ['id' => 'insertionNotes', 'value' => 'Insertion de notes', 'title' => 'Insertion de notes', 'help' => 'Saisir des notes absentes d\'APOGEE.'],
                    ]" />
                    <x-form.years name="AnneeCon" :from="2022" :to="2025" :value="$demande->annee_inscription" />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Étudiant" description="L'étudiant concerné par les notes.">
                <div class="row g-4">
                    <x-form.input name="NomPrenom" label="Nom & Prénom" :value="$demande->NomPrenom" />
                    <x-form.input name="NumApogee" label="Numéro APOGEE" :value="$demande->NumApogee" inputmode="numeric" />
                    <x-form.select name="typ" label="Cycle" :options="config('demandes.cycles')" :value="$demande->cycle" placeholder="Choisir un cycle…" />
                    <x-form.input name="flr" label="Filière" :value="$demande->filiere" help="Intitulé de la filière tel qu'il apparaît dans APOGEE." />
                    <x-form.choices name="Semestre" legend="Semestre" compact :value="$demande->Semestre" :options="$semestres" />
                </div>
            </x-form.section>

            <x-form.section step="3" title="Modules" description="Un module par ligne : la note actuelle et la note à enregistrer.">
                <x-form.rows name="modules" one="module" many="modules" of="du module" remove-label="le module" add-label="Ajouter un module"
                    list-label="Liste des modules" :rows="(array) $demande->modules" :columns="[
                        'M' => ['label' => 'Module', 'placeholder' => 'Nom du module', 'width' => '2fr', 'min' => '10rem'],
                        'S' => ['label' => 'Session', 'placeholder' => 'Ex. : Normale'],
                        'NI' => ['label' => 'Note initiale', 'placeholder' => 'Ex. : 08,50', 'inputmode' => 'decimal'],
                        'NC' => ['label' => 'Note corrigée', 'placeholder' => 'Ex. : 12,00', 'inputmode' => 'decimal'],
                    ]" />
            </x-form.section>

            <x-form.section step="4" title="Justification" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="raison" label="Raison du retard d'insertion ou de correction des notes" :value="$demande->raison_retard"
                    help="Expliquez pourquoi les notes n'ont pas été saisies ou corrigées dans les délais." />
            </x-form.section>

            <x-form.actionbar label="Enregistrer et voir le PDF" hint="Les modifications sont enregistrées à la génération du PDF." />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_resultat_etudiant_modifiee_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
