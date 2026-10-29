{{-- Sticky bottom bar of a demand form; also loads the shared form behaviour (forms.js). --}}
@props([
    'form' => 'pdfForm',
    'trigger' => 'generatePdfBtn',
    'label' => 'Aperçu du PDF',
    'hint' => "Vérifiez l'aperçu avant de télécharger le document.",
    'reset' => true,
])

<div class="uit-actionbar">
    <div class="uit-actionbar-inner">
        @if ($reset)
            <button type="button" class="btn btn-light-outline" data-reset="{{ $form }}">
                <i class="fa fa-rotate-left me-1" aria-hidden="true"></i> <span class="uit-btn-label">Réinitialiser</span>
            </button>
        @endif
        <p class="uit-actionbar-hint">{{ $hint }}</p>
        <button type="button" id="{{ $trigger }}" class="btn btn-primary">
            <i class="fa fa-eye me-1" aria-hidden="true"></i> {{ $label }}
        </button>
    </div>
</div>

@once
    @push('scripts')
        <script src="{{ asset('assets/js/forms.js') }}?v={{ filemtime(public_path('assets/js/forms.js')) }}"></script>
    @endpush
@endonce
