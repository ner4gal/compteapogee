@extends('layouts.app')

@section('title', 'Demande de fermeture definitive de compte APOGEE')

@section('content')
<div class="bg-body-extra-light">
    <div class="content content-full">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-alt bg-body-light px-4 py-2 rounded push">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Accueil / Table de bord</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('Demands') }}">Demandes</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">Fermeture definitive compte APOGEE</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-12 col-md-6 col-xl-6">
                <a class="block block-rounded block-bordered block-link-shadow text-center" href="{{ route('home') }}">
                    <div class="block-content">
                        <p class="my-2">
                            <i class="fa fa-compass fa-2x text-muted"></i>
                        </p>
                        <p class="fw-semibold">Accueil / Table de bord</p>
                    </div>
                </a>
            </div>
            <div class="col-12 col-md-6 col-xl-6">
                <a class="block block-rounded block-bordered block-link-shadow text-center" href="{{ route('Demands') }}">
                    <div class="block-content">
                        <p class="my-2">
                            <i class="fa fa-file-word fa-2x text-muted"></i>
                        </p>
                        <p class="fw-semibold">Les Demandes Administratives</p>
                    </div>
                </a>
            </div>
        </div>

        <h2 class="text-center mb-4">
            <i class="fa fa-lock me-2 text-muted"></i>
            Demande de fermeture definitive de compte APOGEE
        </h2>

        <form id="pdfForm" method="POST" action="{{ route('verrouillage.compte.apogee.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Etablissement</label>
                <input
                    type="text"
                    name="etablissement"
                    class="form-control"
                    value="{{ old('etablissement', $apogeeUser->etablissement ?? '') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Date de la demande</label>
                <input
                    type="date"
                    name="date_demande"
                    class="form-control"
                    value="{{ old('date_demande', now()->format('Y-m-d')) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Fonction</label>
                <input
                    type="text"
                    name="fonction"
                    class="form-control"
                    value="{{ old('fonction', $apogeeUser->fonction ?? '') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Nom & Prénom</label>
                <input
                    type="text"
                    name="nom_prenom"
                    class="form-control"
                    value="{{ old('nom_prenom', $apogeeUser->nom_prenom ?? $user->name) }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Username APOGEE</label>
                <input
                    type="text"
                    name="username_apogee"
                    class="form-control"
                    value="{{ old('username_apogee', $apogeeUser->nom_utilisateur_apogee ?? '') }}"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">Pourquoi vous avez besoin de fermer definitivement le compte</label>
                <textarea
                    name="motif_verrouillage"
                    rows="5"
                    class="form-control"
                    required
                >{{ old('motif_verrouillage') }}</textarea>
            </div>

            <button type="button" id="generatePdfBtn" class="btn btn-primary w-100">
                Générer la demande
            </button>
        </form>
    </div>
</div>

<x-pdf-preview-modal filename="demande_fermeture_compte_apogee_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
