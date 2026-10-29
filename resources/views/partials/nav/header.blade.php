@php
    $categories = config('demandes.categories');
    $demandeActive = collect($categories)->flatMap(fn ($c) => $c['items'])->contains(fn ($i) => request()->routeIs($i['route']));
    $user = auth()->user();
    $userName = session('user_name') ?? $user->name;
    $avatar = session('user_avatar') ?? $user->avatar;
    $initials = collect(preg_split('/\s+/', trim($userName)))->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
@endphp

<header id="page-header" class="uit-header">
    <div class="content-header">
        <div class="d-flex align-items-center">
            <a class="uit-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/uit-logo-header.png') }}" alt="Université Ibn Tofail" width="117" height="48">
                <span class="uit-brand-name">Portail APOGEE<small>Demandes administratives</small></span>
            </a>

            <nav aria-label="Navigation principale" class="d-none d-lg-block">
                <ul class="uit-topnav">
                    <li>
                        <a class="uit-topnav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"
                            @if (request()->routeIs('home')) aria-current="page" @endif>
                            <i class="fa fa-house" aria-hidden="true"></i> Tableau de bord
                        </a>
                    </li>
                    <li class="dropdown">
                        <button type="button" class="uit-topnav-link {{ $demandeActive ? 'active' : '' }}" data-bs-toggle="dropdown"
                            data-bs-auto-close="true" data-bs-display="static" aria-expanded="false" id="uitDemandesMenu">
                            <i class="fa fa-file-lines" aria-hidden="true"></i> Demandes
                            <i class="fa fa-chevron-down small" aria-hidden="true"></i>
                        </button>
                        <div class="dropdown-menu uit-megamenu" aria-labelledby="uitDemandesMenu">
                            <div class="uit-megamenu-grid">
                                @foreach ($categories as $category)
                                    <div>
                                        <p class="uit-menu-heading">
                                            <i class="fa {{ $category['icon'] }}" aria-hidden="true"></i> {{ $category['label'] }}
                                        </p>
                                        @foreach ($category['items'] as $item)
                                            @php $active = request()->routeIs($item['route']); @endphp
                                            <a class="dropdown-item uit-menu-item {{ $active ? 'active' : '' }}" href="{{ route($item['route']) }}"
                                                @if ($active) aria-current="page" @endif>
                                                <span class="uit-icon-tile" aria-hidden="true"><i class="fa {{ $item['icon'] }}"></i></span>
                                                <span>
                                                    <span class="uit-menu-item-title">{{ $item['label'] }}</span>
                                                    <span class="uit-menu-item-desc">{{ $item['description'] }}</span>
                                                </span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </li>
                </ul>
            </nav>
        </div>

        <div class="d-flex align-items-center gap-2">
            <div class="dropdown d-none d-lg-block">
                <button type="button" class="uit-topnav-link" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="uit-user">
                        @if ($avatar)
                            <img class="uit-avatar" src="{{ $avatar }}" alt="" referrerpolicy="no-referrer"
                                onerror="this.hidden = true; this.nextElementSibling.hidden = false;">
                        @endif
                        <span class="uit-avatar" aria-hidden="true" @if ($avatar) hidden @endif>{{ $initials }}</span>
                        <span>{{ $userName }}</span>
                    </span>
                    <i class="fa fa-chevron-down small" aria-hidden="true"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="{{ route('Profile') }}"><i class="fa fa-id-badge me-2" aria-hidden="true"></i>Mon profil APOGEE</a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item"><i class="fa fa-right-from-bracket me-2" aria-hidden="true"></i>Se déconnecter</button>
                    </form>
                </div>
            </div>

            <button type="button" class="btn btn-light-outline d-lg-none" data-toggle="layout" data-action="sidebar_toggle"
                aria-label="Ouvrir le menu" aria-controls="sidebar">
                <i class="fa fa-fw fa-bars" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>
