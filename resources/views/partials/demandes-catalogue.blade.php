{{-- One card per type of demand, grouped by category (config/demandes.php). --}}
@foreach (config('demandes.categories') as $category)
    <section class="uit-catalogue-group" aria-labelledby="cat-{{ $category['key'] }}">
        <h3 class="uit-subheading" id="cat-{{ $category['key'] }}">
            <i class="fa {{ $category['icon'] }} me-1" aria-hidden="true"></i> {{ $category['label'] }}
        </h3>
        <ul class="uit-cards list-unstyled">
            @foreach ($category['items'] as $item)
                <li class="uit-card">
                    <span class="uit-icon-tile" aria-hidden="true"><i class="fa {{ $item['icon'] }}"></i></span>
                    <h4 class="uit-card-title">{{ $item['label'] }}</h4>
                    <p class="uit-card-text">{{ $item['description'] }}</p>
                    <a class="btn btn-outline-primary btn-sm uit-card-action stretched-link" href="{{ route($item['route']) }}">
                        <i class="fa fa-plus me-1" aria-hidden="true"></i> <span class="uit-card-action-label">Nouvelle demande</span><span class="visually-hidden"> : {{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </section>
@endforeach
