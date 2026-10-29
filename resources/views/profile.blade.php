@extends('layouts.app')

@section('title', 'Mon accès APOGÉE')

@section('page_header')
    @include('partials.page-header', [
        'title' => 'Mon accès au portail APOGEE',
        'description' => 'Le portail est réservé aux comptes APOGEE validés par le service APOGEE.',
        'icon' => 'fa-key',
        'crumbs' => ['Mon compte', 'Mon accès'],
    ])
@endsection

@section('content')
    <div class="uit-container">
        @if ($apogeeUser ?? false)
            <section class="uit-section" aria-labelledby="access-title">
                <div class="uit-section-body">
                    <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                        <h2 class="h5 fw-bold m-0" id="access-title">Votre demande d'accès</h2>
                        <x-status-badge :status="$apogeeUser->acces_apogee_statut" />
                    </div>

                    @if ($apogeeUser->acces_apogee_statut === 'Accès refusé')
                        <p>Votre demande n'a pas été acceptée. Contactez le service APOGEE pour en connaître la raison, puis corrigez votre demande si nécessaire.</p>
                    @elseif ($apogeeUser->acces_apogee_statut === 'Accès accordé')
                        <p>Votre accès est actif : vous pouvez faire vos demandes depuis le tableau de bord.</p>
                    @else
                        <p>Votre demande a bien été enregistrée. Le service APOGEE la vérifie : vous aurez accès au portail dès sa validation (vous recevrez un e-mail).</p>
                    @endif

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        @if ($apogeeUser->acces_apogee_statut === 'Accès accordé')
                            <a href="{{ route('home') }}" class="btn btn-primary"><i class="fa fa-house me-1" aria-hidden="true"></i> Aller au tableau de bord</a>
                        @endif
                        <a href="{{ route('CreateAppogetDemand') }}" class="btn btn-light-outline">
                            <i class="fa fa-pen-to-square me-1" aria-hidden="true"></i> Voir / modifier ma demande
                        </a>
                    </div>
                </div>
            </section>
        @else
            <section class="uit-section" aria-labelledby="welcome-title">
                <div class="uit-section-body">
                    <h2 class="h5 fw-bold" id="welcome-title">Bienvenue sur le portail APOGEE</h2>
                    <p>Pour utiliser le portail, faites d'abord votre demande de compte APOGEE. Elle est validée par le service APOGEE ; vous recevez un e-mail dès que votre accès est ouvert.</p>
                    <ol class="mb-4">
                        <li>Remplissez votre demande de compte (établissement, centres, privilèges).</li>
                        <li>Vérifiez l'aperçu puis téléchargez le PDF de votre demande.</li>
                        <li>Après validation, toutes les demandes administratives sont disponibles.</li>
                    </ol>
                    <a href="{{ route('CreateAppogetDemand') }}" class="btn btn-primary">
                        <i class="fa fa-user-plus me-1" aria-hidden="true"></i> Faire ma demande de compte APOGEE
                    </a>
                </div>
            </section>
        @endif
    </div>
@endsection
