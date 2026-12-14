@extends('layouts.app')

@section('title', 'Demande de fermeture definitive de compte APOGEE')

@section('page_header')
    @include('partials.page-header')
@endsection

@php
    $etablissement = old('etablissement', $apogeeUser->etablissement ?? '');
    $etablissements = config('demandes.etablissements');
    // Keep a profile value that is not in the list rather than losing it.
    if ($etablissement && ! in_array($etablissement, $etablissements, true)) {
        $etablissements[] = $etablissement;
    }
@endphp

@section('content')
    <div class="uit-container">
        <div class="uit-callout" role="note">
            <i class="fa fa-triangle-exclamation" aria-hidden="true"></i>
            <div>
                <strong>La fermeture est définitive.</strong>
                Le compte APOGEE ne pourra plus être utilisé. Pour une absence temporaire, contactez le service APOGEE au lieu de faire cette demande.
            </div>
        </div>

        <form id="pdfForm" method="POST" action="{{ route('verrouillage.compte.apogee.store') }}" novalidate data-uit-form>
            @csrf
            <x-form.required-note />

            <x-form.section step="1" title="Compte à fermer" description="Pré-rempli depuis votre profil APOGEE : vérifiez les informations.">
                <div class="row g-4">
                    <x-form.select name="etablissement" label="Établissement" :options="$etablissements" :value="$etablissement" col="col-md-8"
                        searchable remember="etablissement" placeholder="Rechercher un établissement…" />
                    <x-form.date name="date_demande" :value="old('date_demande', now()->format('Y-m-d'))" />
                    <x-form.input name="nom_prenom" label="Nom & Prénom" :value="old('nom_prenom', $apogeeUser->nom_prenom ?? $user->name)" />
                    <x-form.input name="fonction" label="Fonction" :value="old('fonction', $apogeeUser->fonction ?? '')" placeholder="Ex. : Gestionnaire de scolarité" />
                    <x-form.input name="username_apogee" label="Nom d'utilisateur APOGEE" :value="old('username_apogee', $apogeeUser->nom_utilisateur_apogee ?? '')"
                        placeholder="Ex. : agent.fs" help="L'identifiant utilisé pour se connecter à APOGEE." />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Motif" description="Ce texte apparaît tel quel sur le document.">
                <x-form.textarea name="motif_verrouillage" label="Pourquoi le compte doit-il être fermé définitivement ?" rows="5"
                    :value="old('motif_verrouillage')"
                    placeholder="Ex. : Départ à la retraite de l'agent le 30/09/2026 ; le compte n'a plus d'utilisateur."
                    help="Indiquez la raison et, si possible, la date à partir de laquelle le compte n'est plus utilisé." />
            </x-form.section>

            <x-form.actionbar />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_fermeture_compte_apogee_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
