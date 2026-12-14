@extends('layouts.app')

@section('title', 'Modifier mon profil APOGÉE')

@section('page_header')
    @include('partials.page-header', [
        'title' => 'Modifier mon profil APOGEE',
        'description' => 'Demandez la modification de vos centres ou de vos privilèges APOGEE.',
        'icon' => 'fa-id-badge',
        'crumbs' => ['Mon compte', 'Modifier mon profil'],
    ])
@endsection

@section('content')
    @include('partials.apogee-account-form', [
        'action' => route('DommendModification.doc'),
        'profile' => $apogeeUser,
        'actionLabel' => 'Envoyer et voir le PDF',
        'filename' => 'demande_modification_compte_apogee_' . now()->format('Y-m-d') . '.pdf',
    ])
@endsection
