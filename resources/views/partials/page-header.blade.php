{{-- Title + one-line description of the current page. Demand pages are found in
     config/demandes.php; other pages pass $title, $description and $icon. --}}
@php
    $header = null;
    if (isset($title)) {
        $header = ['title' => $title, 'description' => $description ?? null, 'icon' => $icon ?? 'fa-house', 'crumbs' => $crumbs ?? []];
    } else {
        foreach (config('demandes.categories') as $category) {
            foreach ($category['items'] as $item) {
                if (request()->routeIs($item['route'])) {
                    $header = [
                        'title' => $item['label'],
                        'description' => $item['description'],
                        'icon' => $item['icon'],
                        'crumbs' => [$category['label'], $item['short']],
                    ];
                }
            }
        }
    }
@endphp

@if ($header)
    <div class="uit-page-header">
        <div class="uit-page-header-inner {{ ! empty($wide) ? 'uit-wide' : '' }}">
            @if ($header['crumbs'])
                <nav aria-label="Fil d'Ariane">
                    <ol class="breadcrumb uit-breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Tableau de bord</a></li>
                        <li class="breadcrumb-item">{{ $header['crumbs'][0] }}</li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $header['crumbs'][1] }}</li>
                    </ol>
                </nav>
            @endif
            <div class="uit-page-title">
                <span class="uit-icon-tile" aria-hidden="true"><i class="fa {{ $header['icon'] }}"></i></span>
                <div>
                    <h1>{{ $header['title'] }}</h1>
                    @if ($header['description'])
                        <p>{{ $header['description'] }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif
