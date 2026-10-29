@extends('layouts.app')

@section('title', 'Calcul Note - Demande de calcul des notes')

@section('page_header')
    @include('partials.page-header')
@endsection

@php
    $semestres = collect(range(1, 6))->map(fn ($i) => ['id' => "sem$i", 'value' => "Semestre $i", 'title' => "Semestre $i"])->all();
@endphp

@section('content')
    <div class="uit-container">
        <form id="pdfForm" method="POST" action="{{ route('demande.calcul.store') }}" novalidate data-uit-form>
            @csrf
            <x-form.required-note />

            <x-form.section step="1" title="Établissement & demande" description="Qui fait la demande et quand.">
                <div class="row g-4">
                    <x-form.etablissement />
                    <x-form.date />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Étudiant" description="L'étudiant dont les notes doivent être calculées.">
                <div class="row g-4">
                    <x-form.input name="NomPrenomETD" label="Nom & Prénom" placeholder="Ex. : Benali Youssef" />
                    <x-form.input name="NumETD" label="Numéro d'Apogée" placeholder="Ex. : 20231456" inputmode="numeric" />
                    <x-form.select name="cycle" label="Cycle" :options="config('demandes.cycles')" placeholder="Choisir un cycle…" />
                    <x-form.input name="filiere" label="Filière" placeholder="Ex. : Sciences Mathématiques et Informatique"
                        help="Intitulé de la filière tel qu'il apparaît dans APOGEE." />
                    <x-form.years name="AnneeCon" :from="2021" :to="2024" />
                </div>
            </x-form.section>

            <x-form.section step="3" title="Semestres concernés" description="Cochez un ou plusieurs semestres.">
                <div class="row">
                    <x-form.choices name="semesters[]" type="checkbox" legend="Semestres" compact :options="$semestres" />
                </div>
            </x-form.section>

            <x-form.section step="4" title="Justification" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="mtf" label="Raison de la demande"
                    placeholder="Ex. : Les résultats du semestre n'ont pas été calculés après la saisie tardive d'une note de rattrapage."
                    help="Expliquez pourquoi le calcul des notes est demandé." />
            </x-form.section>

            <x-form.actionbar />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_calcul_notes_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
