@extends('layouts.app')

@section('title', "Demande d'ouverture ou de modification d'un compte APOGEE")

@section('page_header')
    @include('partials.page-header')
@endsection

@section('content')
    @include('partials.apogee-account-form', [
        'action' => route('generate.doc'),
        'profile' => null,
        'withNature' => true,
        'filename' => 'demande_compte_apogee_' . now()->format('Y-m-d') . '.pdf',
    ])
@endsection
