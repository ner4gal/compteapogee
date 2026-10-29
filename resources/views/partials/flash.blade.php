{{-- Session messages are shown as toasts by public/assets/js/uit.js; validation errors from
     non-AJAX forms stay visible at the top of the page. --}}
@php
    $types = ['success' => 'success', 'warning' => 'warning', 'error' => 'error'];
    $titles = ['success' => 'Opération réussie', 'warning' => 'Attention', 'error' => 'Erreur'];
    $flashes = collect($types)
        ->filter(fn ($type, $key) => session()->has($key))
        ->map(fn ($type, $key) => ['type' => $type, 'title' => $titles[$key], 'message' => session($key)])
        ->values();
@endphp

@if ($flashes->isNotEmpty())
    <script type="application/json" id="uitFlash">{!! json_encode($flashes, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    <noscript>
        <div class="content pb-0">
            @foreach ($flashes as $flash)
                <div class="alert alert-{{ $flash['type'] === 'error' ? 'danger' : $flash['type'] }}">{{ $flash['message'] }}</div>
            @endforeach
        </div>
    </noscript>
@endif

@if ($errors->any())
    <div class="content pb-0">
        <div class="alert alert-danger alert-dismissible" role="alert">
            <p class="mb-1">Veuillez corriger les erreurs suivantes :</p>
            <ul class="mb-0">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    </div>
@endif
