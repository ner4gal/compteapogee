@extends('layouts.app')

@section('title', "Modifier la demande d'annulation d'inscription")

@section('page_header')
    @include('partials.edit-page-header', ['route' => 'annulation.inscription.form', 'date' => $demand->date_demande])
@endsection

@section('content')
    <div class="uit-container">
        <div class="uit-callout uit-callout-info" role="note">
            <i class="fa fa-circle-info" aria-hidden="true"></i>
            <div>Statut actuel : <x-status-badge :status="$demand->statut" /> Une demande modifiée repasse « En attente ».</div>
        </div>

        <form id="pdfForm" method="POST" action="{{ route('annulation.inscription.update', $demand->id) }}" novalidate data-uit-form>
            @csrf
            @method('PUT')
            <x-form.required-note />

            <x-form.section step="1" title="Établissement & formation" description="L'établissement, la formation et l'année dont l'inscription doit être annulée.">
                <div class="row g-4">
                    <x-form.etablissement :value="$demand->etablissement" />
                    <x-form.date :value="$demand->date_demande->format('Y-m-d')" />
                    <x-form.select name="typ" label="Cycle" :options="config('demandes.cycles')" :value="$demand->cycle" placeholder="Choisir un cycle…" />
                    <x-form.input name="flr" label="Filière" :value="$demand->filiere" help="Intitulé de la filière tel qu'il apparaît dans APOGEE." />
                    <x-form.years name="aneINS" :from="2015" :to="2023" :value="$demand->annee_inscription" help="L'année universitaire dont l'inscription doit être annulée." />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Étudiants" description="Un étudiant par ligne : numéro APOGEE et nom complet.">
                <x-form.rows name="students" paste duplicate="apogee" :rows="(array) $demand->students" :columns="[
                    'apogee' => ['label' => 'N° Apogée', 'placeholder' => 'Ex. : 20231456', 'inputmode' => 'numeric', 'width' => '1fr', 'example' => ['20231456', '20231789']],
                    'name' => ['label' => 'Nom & Prénom', 'placeholder' => 'Nom et prénom', 'width' => '2fr', 'min' => '10rem', 'example' => ['Benali Youssef', 'El Amrani Salma']],
                ]" />
            </x-form.section>

            <x-form.section step="3" title="Justification" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="mtf" label="Raison de l'annulation" :value="$demand->raison_retard"
                    help="Expliquez pourquoi l'inscription doit être annulée." />
            </x-form.section>

            <x-form.actionbar label="Enregistrer et voir le PDF" hint="Les modifications sont enregistrées à la génération du PDF." />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_annulation_inscription_modifiee_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
