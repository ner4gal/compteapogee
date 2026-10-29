@php
    $flashes = [
        'success' => 'alert-success',
        'warning' => 'alert-warning',
        'error' => 'alert-danger',
    ];
@endphp

@if (collect($flashes)->keys()->contains(fn ($key) => session()->has($key)) || $errors->any())
    <div class="content pb-0">
        @foreach ($flashes as $key => $class)
            @if (session()->has($key))
                <div class="alert {{ $class }} alert-dismissible" role="alert">
                    {{ session($key) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
                </div>
            @endif
        @endforeach

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible" role="alert">
                <p class="mb-1">Veuillez corriger les erreurs suivantes :</p>
                <ul class="mb-0">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif
    </div>
@endif
