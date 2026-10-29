<!doctype html>
<html lang="fr" class="remember-theme">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width,initial-scale=1.0">

    <title>@hasSection('title')@yield('title') | @endif Apogée UIT | Portail Administratif</title>

    <meta name="description" content="Portail administratif APOGEE de l'Université Ibn Tofail : demandes de compte et demandes administratives.">
    <meta name="author" content="Université Ibn Tofail">
    <!-- Internal portal: keep it out of search engines. -->
    <meta name="robots" content="noindex, nofollow">

    <!-- Open Graph Meta -->
    <meta property="og:title" content="Apogée UIT | Portail Administratif">
    <meta property="og:site_name" content="Apogée UIT">
    <meta property="og:description" content="Portail administratif APOGEE de l'Université Ibn Tofail.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:image" content="{{ asset('assets/media/favicons/logo.png') }}">

    <!-- Icons -->
    <link rel="shortcut icon" href="{{ asset('assets/media/favicons/logo.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('assets/media/favicons/logo.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/media/favicons/logo.png') }}">
    <!-- END Icons -->

    <!-- Stylesheets -->
    <!-- Dashmix framework -->
    <link rel="stylesheet" id="css-main" href="{{ asset('assets/css/dashmix.min.css') }}">
    <link rel="stylesheet" id="css-theme" href="{{ asset('assets/css/themes/xpro.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/select2/css/select2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/uit.css') }}?v={{ filemtime(public_path('assets/css/uit.css')) }}">
    <!-- END Stylesheets -->

    <!-- Load and set color theme + dark mode preference (blocking script to prevent flashing) -->
    <script src="{{ asset('assets/js/setTheme.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('assets/select2/js/select2.min.js') }}"></script>
</head>

<body>
    <a class="uit-skip-link" href="#main-container">Aller au contenu</a>

    <div id="page-container" class="side-scroll page-header-fixed main-content-boxed">

        @include('partials.nav.sidebar')

        @include('partials.nav.header')

        <!-- Main Content -->
        <main id="main-container" tabindex="-1">
            @hasSection('page_header')
                @yield('page_header')
            @else
                <!-- Hero (pages not redesigned yet) -->
                <div class="bg-header-dark">
                    <div class="content content-full">
                        <div class="row pt-0 justify-content-center text-center">
                            <div class="col-12 py-3 d-flex flex-column align-items-center">
                                <h2 class="fw-bold text-white mb-1">Apogée UIT | Portail Administratif</h2>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END Hero -->
            @endif

            @include('partials.flash')

            @yield('content')
        </main>
        <!-- END Main Content -->

        <!-- Footer -->
        <footer id="page-footer" class="bg-body-light">
            <div class="content py-0">
                <div class="row fs-sm">
                    <div class="col-sm-12 order-sm-1 text-center ">
                        <a class="fw-semibold" href="https://www.uit.ac.ma/" target="_blank">Ibn Tofail University</a>
                        &copy; <span data-toggle="year-copy"></span>
                    </div>
                </div>
            </div>
        </footer>
        <!-- END Footer -->
    </div>

    {{-- Toast notifications (public/assets/js/uit.js) --}}
    <div id="uitToasts" class="uit-toasts" aria-live="polite" aria-atomic="false"></div>

    <!-- Dashmix JS -->
   <!-- Scripts -->
   <script src="{{ asset('assets/js/dashmix.app.min.js') }}"></script>
    <script src="{{ asset('assets/js/uit.js') }}?v={{ filemtime(public_path('assets/js/uit.js')) }}"></script>
    {{-- Page-specific libraries (e.g. DataTables on the admin dashboard) are pushed by the pages. --}}
    @yield('scripts')
    @stack('scripts')
</body>

</html>
