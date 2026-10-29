{{-- Title + one-line description of the current demand, taken from config/demandes.php. --}}
@php
    $current = null;
    foreach (config('demandes.categories') as $category) {
        foreach ($category['items'] as $item) {
            if (request()->routeIs($item['route'])) {
                $current = ['category' => $category, 'item' => $item];
            }
        }
    }
@endphp

@if ($current)
    <div class="uit-page-header">
        <div class="uit-page-header-inner">
            <nav aria-label="Fil d'Ariane">
                <ol class="breadcrumb uit-breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Tableau de bord</a></li>
                    <li class="breadcrumb-item">{{ $current['category']['label'] }}</li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $current['item']['short'] }}</li>
                </ol>
            </nav>
            <div class="uit-page-title">
                <span class="uit-icon-tile" aria-hidden="true"><i class="fa {{ $current['item']['icon'] }}"></i></span>
                <div>
                    <h1>{{ $current['item']['label'] }}</h1>
                    <p>{{ $current['item']['description'] }}</p>
                </div>
            </div>
        </div>
    </div>
@endif
