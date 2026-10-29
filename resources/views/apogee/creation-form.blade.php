@extends('layouts.app')

@section('title', 'Demande de compte APOGÉE')

@section('page_header')
    @include('partials.page-header', [
        'title' => 'Ma demande de compte APOGEE',
        'description' => 'Renseignez votre profil APOGEE : le service APOGEE valide la demande avant d\'ouvrir l\'accès au portail.',
        'icon' => 'fa-key',
        'crumbs' => ['Mon compte', 'Demande de compte'],
    ])
@endsection

@section('content')
    @include('partials.apogee-account-form', [
        'action' => route('generate.doc'),
        'profile' => $apogeeUser,
        'actionLabel' => 'Envoyer et voir le PDF',
        'filename' => 'demande_compte_apogee_' . now()->format('Y-m-d') . '.pdf',
    ])
@endsection
