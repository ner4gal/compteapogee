{{-- Off-canvas menu on small screens (Dashmix #sidebar, toggled by data-action="sidebar_toggle"). --}}
<nav id="sidebar" class="uit-sidebar" aria-label="Menu">
    <div class="content-header">
        <a class="uit-brand" href="{{ route('home') }}">
            <img src="{{ asset('images/uit-logo-header.png') }}" alt="Université Ibn Tofail" width="117" height="48">
        </a>
        <button type="button" class="btn btn-sm btn-light-outline" data-toggle="layout" data-action="sidebar_close" aria-label="Fermer le menu">
            <i class="fa fa-xmark" aria-hidden="true"></i>
        </button>
    </div>

    <div class="js-sidebar-scroll">
        <div class="content-side">
            <ul class="nav-main">
                <li class="nav-main-item">
                    <a class="nav-main-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"
                        @if (request()->routeIs('home')) aria-current="page" @endif>
                        <i class="nav-main-link-icon fa fa-house" aria-hidden="true"></i>
                        <span class="nav-main-link-name">Tableau de bord</span>
                    </a>
                </li>

                @foreach (config('demandes.categories') as $category)
                    <li class="nav-main-heading">{{ $category['label'] }}</li>
                    @foreach ($category['items'] as $item)
                        @php $active = request()->routeIs($item['route']); @endphp
                        <li class="nav-main-item">
                            <a class="nav-main-link {{ $active ? 'active' : '' }}" href="{{ route($item['route']) }}"
                                @if ($active) aria-current="page" @endif>
                                <i class="nav-main-link-icon fa {{ $item['icon'] }}" aria-hidden="true"></i>
                                <span class="nav-main-link-name">{{ $item['short'] }}</span>
                            </a>
                        </li>
                    @endforeach
                @endforeach

                <li class="nav-main-heading">Mon compte</li>
                <li class="nav-main-item">
                    <a class="nav-main-link" href="{{ route('Profile') }}">
                        <i class="nav-main-link-icon fa fa-id-badge" aria-hidden="true"></i>
                        <span class="nav-main-link-name">Mon profil APOGEE</span>
                    </a>
                </li>
                <li class="nav-main-item">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-main-link border-0 bg-transparent w-100 text-start">
                            <i class="nav-main-link-icon fa fa-right-from-bracket" aria-hidden="true"></i>
                            <span class="nav-main-link-name">Se déconnecter</span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
