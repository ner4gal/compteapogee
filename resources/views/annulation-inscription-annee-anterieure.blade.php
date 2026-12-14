@extends('layouts.app')

@section('title', "Demande d'annulation d'inscription administrative à une année antérieure")

@section('page_header')
    @include('partials.page-header')
@endsection

@section('content')
    <div class="uit-container">
        <form id="pdfForm" method="POST" action="{{ route('annulation.inscription.generate') }}" novalidate data-uit-form>
            @csrf
            <x-form.required-note />

            <x-form.section step="1" title="Établissement & formation" description="L'établissement, la formation et l'année dont l'inscription doit être annulée.">
                <div class="row g-4">
                    <x-form.etablissement />
                    <x-form.date />
                    <x-form.select name="typ" label="Cycle" :options="config('demandes.cycles')" placeholder="Choisir un cycle…" />
                    <x-form.input name="flr" label="Filière" placeholder="Ex. : Sciences Économiques et Gestion"
                        help="Intitulé de la filière tel qu'il apparaît dans APOGEE." />
                    <x-form.years name="aneINS" :from="2015" :to="2023" help="L'année universitaire dont l'inscription doit être annulée." />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Étudiants" description="Un étudiant par ligne : numéro APOGEE et nom complet.">
                <x-form.rows name="students" paste duplicate="apogee" :columns="[
                    'apogee' => ['label' => 'N° Apogée', 'placeholder' => 'Ex. : 20231456', 'inputmode' => 'numeric', 'width' => '1fr', 'example' => ['20231456', '20231789']],
                    'name' => ['label' => 'Nom & Prénom', 'placeholder' => 'Nom et prénom', 'width' => '2fr', 'min' => '10rem', 'example' => ['Benali Youssef', 'El Amrani Salma']],
                ]" />
            </x-form.section>

            <x-form.section step="3" title="Justification" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="mtf" label="Raison de l'annulation"
                    placeholder="Ex. : Inscription enregistrée par erreur dans une filière que l'étudiant n'a pas suivie."
                    help="Expliquez pourquoi l'inscription doit être annulée." />
            </x-form.section>

            <x-form.actionbar />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_annulation_inscription_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
