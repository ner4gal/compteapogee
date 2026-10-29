{{-- Header of an edit page: $route = the demand's form route in config/demandes.php, $date = its date. --}}
@php
    $category = collect(config('demandes.categories'))->first(fn ($c) => collect($c['items'])->contains('route', $route));
    $item = collect($category['items'])->firstWhere('route', $route);
@endphp

@include('partials.page-header', [
    'title' => 'Modifier : ' . $item['label'],
    'description' => 'Demande du ' . optional($date)->format('d/m/Y') . '. Corrigez les informations puis générez à nouveau le PDF.',
    'icon' => $item['icon'],
    'crumbs' => [$category['label'], 'Modifier une demande'],
])
