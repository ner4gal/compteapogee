@props([
    // Name proposed when the user clicks "Télécharger".
    'filename',
    // ids of the form to post and of the button that starts the generation.
    'form' => 'pdfForm',
    'trigger' => 'generatePdfBtn',
])

{{-- Behaviour: public/assets/js/pdf-preview.js. Hide the iframe with d-none only, never an
     inline display: none (the hosting malware scanner strips hidden iframes). --}}
<div class="modal fade" id="pdfPreviewModal" tabindex="-1" aria-labelledby="pdfPreviewModalLabel" aria-hidden="true"
    data-pdf-preview data-pdf-form="{{ $form }}" data-pdf-trigger="{{ $trigger }}">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="pdfPreviewModalLabel">Aperçu du PDF</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body text-center">
                <div data-pdf-loading class="d-flex justify-content-center align-items-center" style="height: 300px;" role="status">
                    <div class="spinner-border text-primary" aria-hidden="true"></div>
                    <p class="ms-3 mb-0">Génération du PDF en cours...</p>
                </div>
                <div data-pdf-error class="alert alert-danger d-none" role="alert"></div>
                <iframe id="pdfPreviewFrame" data-pdf-frame class="d-none w-100 border-0" style="height: 70vh;" title="Aperçu du PDF"></iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-info disabled" data-pdf-print aria-disabled="true">
                    <i class="fa fa-print me-1"></i> Imprimer
                </button>
                <a class="btn btn-primary disabled" href="#" download="{{ $filename }}" data-pdf-download aria-disabled="true">
                    <i class="fa fa-download me-1"></i> Télécharger
                </a>
            </div>
        </div>
    </div>
</div>

@once
    @push('scripts')
        <script src="{{ asset('assets/js/pdf-preview.js') }}?v={{ filemtime(public_path('assets/js/pdf-preview.js')) }}"></script>
    @endpush
@endonce
