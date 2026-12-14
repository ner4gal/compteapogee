@extends('layouts.app')

@section('title', 'Les demandes administratives')

@section('page_header')
    @include('partials.page-header', [
        'title' => 'Demandes administratives',
        'description' => 'Choisissez le type de demande à préparer. Le PDF est généré à la fin du formulaire.',
        'icon' => 'fa-file-lines',
        'wide' => true,
    ])
@endsection

@section('content')
    <div class="uit-container uit-container-wide">
        <section class="uit-block" aria-label="Types de demandes">
            @include('partials.demandes-catalogue')
        </section>
    </div>
@endsection
