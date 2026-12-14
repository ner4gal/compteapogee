@extends('layouts.app')

@section('title', 'Modifier la demande de suppression des notes')

@section('page_header')
    @include('partials.edit-page-header', ['route' => 'suppression.note.etudiant.form', 'date' => $demand->date_demande])
@endsection

@php
    $semestres = collect(range(1, 6))->map(fn ($i) => ['value' => "semestre $i", 'title' => "Semestre $i"])->all();
@endphp

@section('content')
    <div class="uit-container">
        <div class="uit-callout uit-callout-info" role="note">
            <i class="fa fa-circle-info" aria-hidden="true"></i>
            <div>Statut actuel : <x-status-badge :status="$demand->statut" /> Une demande modifiée repasse « En attente ».</div>
        </div>

        <form id="pdfForm" method="POST" action="{{ route('suppression.note.etudiant.update', $demand->id) }}" novalidate data-uit-form>
            @csrf
            @method('PUT')
            <x-form.required-note />

            <x-form.section step="1" title="Établissement & demande" description="Qui fait la demande et pour quelle année.">
                <div class="row g-4">
                    <x-form.etablissement :value="$demand->etablissement" />
                    <x-form.date :value="$demand->date_demande->format('Y-m-d')" />
                    <x-form.years name="AnneeCon" :from="2022" :to="2025" :value="$demand->annee_inscription" />
                    <x-form.choices name="nrtDM" legend="Nature de la demande" value="Suppression des notes" col="col-md-6" :options="[
                        ['id' => 'suppressionNotes', 'value' => 'Suppression des notes', 'title' => 'Suppression des notes', 'help' => 'Retirer des notes enregistrées par erreur.'],
                    ]" />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Étudiant" description="L'étudiant dont les notes doivent être supprimées.">
                <div class="row g-4">
                    <x-form.input name="NomPrenom" label="Nom & Prénom" :value="$demand->NomPrenom" />
                    <x-form.input name="NumApogee" label="Numéro APOGEE" :value="$demand->NumApogee" inputmode="numeric" />
                    <x-form.select name="typ" label="Cycle" :options="config('demandes.cycles')" :value="$demand->cycle" placeholder="Choisir un cycle…" />
                    <x-form.input name="flr" label="Filière" :value="$demand->filiere" help="Intitulé de la filière tel qu'il apparaît dans APOGEE." />
                    <x-form.choices name="Semestre" legend="Semestre" compact :value="$demand->Semestre" :options="$semestres" />
                </div>
            </x-form.section>

            <x-form.section step="3" title="Modules" description="Un module par ligne, avec la session et la note à supprimer.">
                <x-form.rows name="modules" one="module" many="modules" of="du module" remove-label="le module" add-label="Ajouter un module"
                    list-label="Liste des modules" :rows="(array) $demand->modules" :columns="[
                        'M' => ['label' => 'Module', 'placeholder' => 'Nom du module', 'width' => '2fr', 'min' => '10rem'],
                        'S' => ['label' => 'Session', 'placeholder' => 'Ex. : Normale'],
                        'NI' => ['label' => 'Note', 'placeholder' => 'Ex. : 08,50', 'inputmode' => 'decimal'],
                    ]" />
            </x-form.section>

            <x-form.section step="4" title="Justification" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="raison" label="Raison de la suppression des notes" :value="$demand->raison_retard"
                    help="Expliquez pourquoi ces notes doivent être supprimées." />
            </x-form.section>

            <x-form.actionbar label="Enregistrer et voir le PDF" hint="Les modifications sont enregistrées à la génération du PDF." />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_suppression_notes_modifiee_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
