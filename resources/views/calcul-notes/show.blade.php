@extends('layouts.app')

@section('title', 'Modifier la demande de calcul des notes')

@section('page_header')
    @include('partials.edit-page-header', ['route' => 'calcul.notes.show', 'date' => $demand->date_demande])
@endsection

@php
    $semestres = collect(range(1, 6))->map(fn ($i) => ['id' => "sem$i", 'value' => "Semestre $i", 'title' => "Semestre $i"])->all();
@endphp

@section('content')
    <div class="uit-container">
        <div class="uit-callout uit-callout-info" role="note">
            <i class="fa fa-circle-info" aria-hidden="true"></i>
            <div>Statut actuel : <x-status-badge :status="$demand->statut" /></div>
        </div>

        <form id="pdfForm" method="POST" action="{{ route('demande.calcul.update', $demand->id) }}" novalidate data-uit-form>
            @csrf
            @method('PUT')
            <x-form.required-note />

            <x-form.section step="1" title="Établissement & demande" description="Qui fait la demande et quand.">
                <div class="row g-4">
                    <x-form.etablissement :value="$demand->etablissement" />
                    <x-form.date :value="$demand->date_demande->format('Y-m-d')" />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Étudiant" description="L'étudiant dont les notes doivent être calculées.">
                <div class="row g-4">
                    <x-form.input name="NomPrenomETD" label="Nom & Prénom" :value="$demand->NomPrenomETD" />
                    <x-form.input name="NumETD" label="Numéro d'Apogée" :value="$demand->NumETD" inputmode="numeric" />
                    <x-form.select name="cycle" label="Cycle" :options="config('demandes.cycles')" :value="$demand->cycle" placeholder="Choisir un cycle…" />
                    <x-form.input name="filiere" label="Filière" :value="$demand->filiere" help="Intitulé de la filière tel qu'il apparaît dans APOGEE." />
                    <x-form.years name="AnneeCon" :from="2021" :to="2024" :value="$demand->annee_universitaire" />
                </div>
            </x-form.section>

            <x-form.section step="3" title="Semestres concernés" description="Cochez un ou plusieurs semestres.">
                <div class="row">
                    <x-form.choices name="semesters[]" type="checkbox" legend="Semestres" compact :value="$demand->semesters_array" :options="$semestres" />
                </div>
            </x-form.section>

            <x-form.actionbar label="Enregistrer et voir le PDF" hint="Les modifications sont enregistrées à la génération du PDF." />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_calcul_notes_modifiee_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
