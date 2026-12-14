@props([
    // Name proposed when the user clicks "Télécharger".
    'filename',
    // ids of the form to post and of the button that starts the generation.
    'form' => 'pdfForm',
    'trigger' => 'generatePdfBtn',
    // Guidance shown in a toast after the download.
    'nextStep' => config('demandes.pdf_next_step'),
])

{{-- Behaviour: public/assets/js/pdf-preview.js. Hide the iframe with d-none only, never an
     inline display: none (the hosting malware scanner strips hidden iframes). --}}
<div class="modal fade uit-pdf-modal" id="pdfPreviewModal" tabindex="-1" aria-labelledby="pdfPreviewModalLabel"
    aria-describedby="pdfPreviewStatus" aria-hidden="true"
    data-pdf-preview data-pdf-form="{{ $form }}" data-pdf-trigger="{{ $trigger }}" data-pdf-next-step="{{ $nextStep }}">
    <div class="modal-dialog modal-dialog-centered modal-fullscreen-md-down">
        <div class="modal-content">
            <div class="modal-header">
                <div class="me-auto">
                    <h2 class="modal-title" id="pdfPreviewModalLabel">Aperçu du PDF</h2>
                    <div class="uit-pdf-filename"><i class="fa fa-file-pdf me-1" aria-hidden="true"></i>{{ $filename }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer l'aperçu"></button>
            </div>

            <div class="uit-pdf-toolbar" role="toolbar" aria-label="Actions sur le document">
                <button type="button" class="btn btn-light-outline" data-bs-dismiss="modal" data-pdf-edit>
                    <i class="fa fa-pen-to-square me-1" aria-hidden="true"></i> Modifier
                </button>
                <span class="uit-toolbar-spacer"></span>
                <button type="button" class="btn btn-light-outline" data-pdf-print disabled>
                    <i class="fa fa-print me-1" aria-hidden="true"></i> Imprimer
                </button>
                <a class="btn btn-light-outline disabled" href="#" target="_blank" rel="noopener" data-pdf-open data-pdf-toolbar-action aria-disabled="true">
                    <i class="fa fa-arrow-up-right-from-square me-1" aria-hidden="true"></i> Ouvrir dans un onglet
                </a>
                <a class="btn btn-primary disabled" href="#" download="{{ $filename }}" data-pdf-download data-pdf-toolbar-action aria-disabled="true">
                    <i class="fa fa-download me-1" aria-hidden="true"></i> Télécharger
                </a>
            </div>

            <div class="modal-body">
                <p id="pdfPreviewStatus" class="visually-hidden" aria-live="polite" data-pdf-status></p>

                <div class="uit-pdf-state" data-pdf-loading>
                    <div class="spinner-border" aria-hidden="true"></div>
                    <h3>Génération du PDF…</h3>
                    <p>Cela prend généralement quelques secondes.</p>
                </div>

                <div class="uit-pdf-state uit-pdf-error d-none" data-pdf-error>
                    <span class="uit-pdf-state-icon" aria-hidden="true"><i class="fa fa-triangle-exclamation"></i></span>
                    <h3 data-pdf-error-title>Le PDF n'a pas pu être généré</h3>
                    <p data-pdf-error-message></p>
                    <ul class="uit-pdf-errors d-none" data-pdf-error-list></ul>
                    <button type="button" class="btn btn-primary" data-pdf-fix>
                        <i class="fa fa-pen-to-square me-1" aria-hidden="true"></i> Corriger le formulaire
                    </button>
                </div>

                {{-- Small screens: browsers often cannot display a PDF inside a page. --}}
                <div class="uit-pdf-state uit-pdf-ready d-none" data-pdf-ready>
                    <span class="uit-pdf-state-icon" aria-hidden="true"><i class="fa fa-circle-check"></i></span>
                    <h3>Votre document est prêt</h3>
                    <p>L'aperçu n'est pas disponible sur cet appareil. Téléchargez le document ou ouvrez-le dans un nouvel onglet pour le vérifier.</p>
                    <div class="d-grid gap-2 w-100 uit-pdf-ready-actions">
                        <a class="btn btn-primary" href="#" download="{{ $filename }}" data-pdf-download>
                            <i class="fa fa-download me-1" aria-hidden="true"></i> Télécharger le PDF
                        </a>
                        <a class="btn btn-light-outline" href="#" target="_blank" rel="noopener" data-pdf-open>
                            <i class="fa fa-arrow-up-right-from-square me-1" aria-hidden="true"></i> Ouvrir dans un onglet
                        </a>
                    </div>
                </div>

                <iframe id="pdfPreviewFrame" data-pdf-frame class="d-none uit-pdf-frame" title="Aperçu du document PDF"></iframe>
            </div>
        </div>
    </div>
</div>

@once
    @push('scripts')
        <script src="{{ asset('assets/js/pdf-preview.js') }}?v={{ filemtime(public_path('assets/js/pdf-preview.js')) }}"></script>
    @endpush
@endonce
