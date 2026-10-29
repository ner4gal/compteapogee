@extends('layouts.app')

@section('title', "Modifier la demande d'inscription administrative")

@section('page_header')
    @include('partials.edit-page-header', ['route' => 'inscription-annee-anterieure', 'date' => $demande->date_demande])
@endsection

@section('content')
    <div class="uit-container">
        <div class="uit-callout uit-callout-info" role="note">
            <i class="fa fa-circle-info" aria-hidden="true"></i>
            <div>Statut actuel : <x-status-badge :status="$demande->statut" /></div>
        </div>

        <form id="pdfForm" action="{{ route('inscription-annee-anterieure.update', $demande->id) }}" method="POST" novalidate data-uit-form>
            @csrf
            @method('PUT')
            <x-form.required-note />

            <x-form.section step="1" title="Établissement & demande" description="Qui fait la demande, pour quelle formation et quelle année.">
                <div class="row g-4">
                    <x-form.etablissement :value="$demande->etablissement" />
                    <x-form.date :value="$demande->date_demande->format('Y-m-d')" />
                    <x-form.select name="typ" label="Cycle" :options="config('demandes.cycles')" :value="$demande->cycle" placeholder="Choisir un cycle…" />
                    <x-form.input name="flr" label="Filière" :value="$demande->filiere" help="Intitulé de la filière tel qu'il apparaît dans APOGEE." />
                    <x-form.choices name="nrtDM" legend="Nature de la demande" :value="$demande->nature_demande" :options="[
                        ['id' => 'nouvelleInscription', 'value' => 'Nouvelle inscription', 'title' => 'Nouvelle inscription', 'help' => 'Première inscription pour l\'année concernée.'],
                        ['id' => 'reinscription', 'value' => 'Réinscription', 'title' => 'Réinscription', 'help' => 'L\'étudiant était déjà inscrit l\'année précédente.'],
                        ['id' => 'modificationInscription', 'value' => 'Modification d\'une inscription', 'title' => 'Modification d\'une inscription', 'help' => 'Corriger une inscription déjà enregistrée.'],
                    ]" />
                    <x-form.years name="aneINS" :from="2022" :to="2026" :value="$demande->annee_inscription" />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Étudiants" description="Un étudiant par ligne : numéro APOGEE et nom complet.">
                <x-form.rows name="students" paste duplicate="apogee" :rows="(array) $demande->students" :columns="[
                    'apogee' => ['label' => 'N° Apogée', 'placeholder' => 'Ex. : 20231456', 'inputmode' => 'numeric', 'width' => '1fr', 'example' => ['20231456', '20231789']],
                    'name' => ['label' => 'Nom & Prénom', 'placeholder' => 'Nom et prénom', 'width' => '2fr', 'min' => '10rem', 'example' => ['Benali Youssef', 'El Amrani Salma']],
                ]" />
            </x-form.section>

            <x-form.section step="3" title="Justification" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="mtf" label="Raison du retard" :value="$demande->raison_retard"
                    help="Expliquez brièvement pourquoi l'inscription n'a pas été faite dans les délais." />
            </x-form.section>

            <x-form.actionbar label="Enregistrer et voir le PDF" hint="Les modifications sont enregistrées à la génération du PDF." />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_inscription_annee_anterieure_modifiee_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
