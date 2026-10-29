@extends('layouts.app')

@section('title', "Demande d'inscription administrative à une annèe antèrieure")

@section('page_header')
    @include('partials.page-header')
@endsection

@section('content')
    <div class="uit-container">
        <form id="pdfForm" action="{{ url('/inscription-annee-anterieure') }}" method="POST" target="_blank" novalidate data-uit-form>
            @csrf

            <p class="uit-required-note">Les champs marqués <span class="uit-req" aria-hidden="true">*</span> sont obligatoires.</p>

            {{-- 1. Établissement & demande --}}
            <section class="uit-section" aria-labelledby="section-demande">
                <div class="uit-section-header">
                    <span class="uit-section-step" aria-hidden="true">1</span>
                    <div>
                        <h2 id="section-demande">Établissement &amp; demande</h2>
                        <p>Qui fait la demande, pour quelle formation et quelle année.</p>
                    </div>
                </div>
                <div class="uit-section-body">
                    <div class="row g-4">
                        <div class="col-md-8" data-field>
                            <label class="form-label" for="etbl">Établissement <span class="uit-req" aria-hidden="true">*</span></label>
                            <select class="form-select" name="etbl" id="etbl" required data-searchable data-remember="etablissement"
                                data-placeholder="Rechercher un établissement…" aria-describedby="etbl-help">
                                <option value=""></option>
                                @foreach (config('demandes.etablissements') as $etablissement)
                                    <option value="{{ $etablissement }}">{{ $etablissement }}</option>
                                @endforeach
                            </select>
                            <div class="form-text" id="etbl-help">Votre dernier choix est mémorisé sur cet ordinateur.</div>
                        </div>

                        <div class="col-md-4" data-field>
                            <label class="form-label" for="dateDM">Date de la demande <span class="uit-req" aria-hidden="true">*</span></label>
                            <input type="date" name="dateDM" id="dateDM" class="form-control" required data-default-today aria-describedby="dateDM-help">
                            <div class="form-text" id="dateDM-help">Date du jour par défaut.</div>
                        </div>

                        <div class="col-md-6" data-field>
                            <label class="form-label" for="typ">Cycle <span class="uit-req" aria-hidden="true">*</span></label>
                            <select name="typ" id="typ" class="form-select" required>
                                <option value="" disabled selected>Choisir un cycle…</option>
                                @foreach (['Licence', 'Master', 'Lus', 'Mus', 'DUT', 'Classe préparatoire ENCG', 'Classe préparatoire Cycle Ingénieur', 'Cycle Ingénieur', 'Diplome ENCG'] as $cycle)
                                    <option value="{{ $cycle }}">{{ $cycle }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6" data-field>
                            <label class="form-label" for="flr">Filière <span class="uit-req" aria-hidden="true">*</span></label>
                            <input type="text" name="flr" id="flr" class="form-control" required autocomplete="off"
                                placeholder="Ex. : Sciences Mathématiques et Informatique" aria-describedby="flr-help">
                            <div class="form-text" id="flr-help">Intitulé de la filière tel qu'il apparaît dans APOGEE.</div>
                        </div>

                        <div class="col-12">
                            <fieldset class="uit-fieldset" data-field>
                                <legend class="form-label">Nature de la demande <span class="uit-req" aria-hidden="true">*</span></legend>
                                <div class="uit-options">
                                    <div class="uit-option">
                                        <input type="radio" name="nrtDM" id="nouvelleInscription" value="Nouvelle inscription" required>
                                        <label for="nouvelleInscription">
                                            <span class="uit-option-radio" aria-hidden="true"></span>
                                            <span>
                                                <span class="uit-option-title">Nouvelle inscription</span>
                                                <span class="uit-option-help">Première inscription pour l'année concernée.</span>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="uit-option">
                                        <input type="radio" name="nrtDM" id="reinscription" value="Réinscription">
                                        <label for="reinscription">
                                            <span class="uit-option-radio" aria-hidden="true"></span>
                                            <span>
                                                <span class="uit-option-title">Réinscription</span>
                                                <span class="uit-option-help">L'étudiant était déjà inscrit l'année précédente.</span>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="uit-option">
                                        <input type="radio" name="nrtDM" id="modificationInscription" value="Modification d'une inscription">
                                        <label for="modificationInscription">
                                            <span class="uit-option-radio" aria-hidden="true"></span>
                                            <span>
                                                <span class="uit-option-title">Modification d'une inscription</span>
                                                <span class="uit-option-help">Corriger une inscription déjà enregistrée.</span>
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            </fieldset>
                        </div>

                        <div class="col-md-6" data-field>
                            <label class="form-label" for="aneINS">Année universitaire concernée <span class="uit-req" aria-hidden="true">*</span></label>
                            <select class="form-select" name="aneINS" id="aneINS" required aria-describedby="aneINS-help">
                                <option value="" disabled selected>Choisir l'année…</option>
                                @for ($year = 2022; $year <= 2026; $year++)
                                    <option value="{{ $year }}-{{ $year + 1 }}">{{ $year }}-{{ $year + 1 }}</option>
                                @endfor
                            </select>
                            <div class="form-text" id="aneINS-help">L'année antérieure sur laquelle porte l'inscription, pas l'année en cours.</div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 2. Étudiants --}}
            <section class="uit-section" aria-labelledby="section-etudiants">
                <div class="uit-section-header">
                    <span class="uit-section-step" aria-hidden="true">2</span>
                    <div>
                        <h2 id="section-etudiants">Étudiants</h2>
                        <p>Un étudiant par ligne : numéro APOGEE et nom complet.</p>
                    </div>
                </div>
                <div class="uit-section-body" data-student-table data-name="students">
                    <div class="uit-table-toolbar">
                        <span class="uit-counter" aria-live="polite"><i class="fa fa-users" aria-hidden="true"></i> <span data-row-count>1 étudiant</span></span>
                        <span class="flex-grow-1"></span>
                        <button type="button" class="btn btn-light-outline" data-paste-toggle aria-expanded="false" aria-controls="paste-panel">
                            <i class="fa fa-paste me-1" aria-hidden="true"></i> Coller depuis Excel
                        </button>
                    </div>

                    <div class="uit-paste d-none" id="paste-panel" data-paste-panel>
                        <label class="form-label" for="paste-students">Collez les lignes copiées depuis Excel</label>
                        <textarea id="paste-students" class="form-control" rows="5" data-paste-input aria-describedby="paste-help"
                            placeholder="20231456&#9;Benali Youssef&#10;20231789&#9;El Amrani Salma"></textarea>
                        <div class="form-text" id="paste-help">
                            Deux colonnes : N° Apogée puis Nom &amp; Prénom (séparées par une tabulation ou un point-virgule).
                            Les lignes sont ajoutées à la liste.
                        </div>
                        <div class="d-flex gap-2 mt-3">
                            <button type="button" class="btn btn-primary" data-paste-import><i class="fa fa-plus me-1" aria-hidden="true"></i> Ajouter à la liste</button>
                            <button type="button" class="btn btn-light-outline" data-paste-cancel>Annuler</button>
                        </div>
                    </div>

                    <div class="uit-rows">
                        <div class="uit-rows-head" aria-hidden="true">
                            <span>#</span><span>N° Apogée</span><span>Nom &amp; Prénom</span><span></span>
                        </div>
                        <ol class="list-unstyled m-0" data-rows aria-label="Liste des étudiants"></ol>
                    </div>
                    <div class="uit-list-error d-none" data-error-for="students" role="alert"></div>

                    <div class="uit-alert-warning d-none" data-duplicate-warning role="status">
                        <i class="fa fa-triangle-exclamation mt-1" aria-hidden="true"></i>
                        <span data-duplicate-text></span>
                    </div>

                    <button type="button" class="btn btn-outline-primary mt-3" data-add-row>
                        <i class="fa fa-plus me-1" aria-hidden="true"></i> Ajouter un étudiant
                    </button>

                    <template data-row-template>
                        <li class="uit-row" data-row>
                            <span class="uit-row-num" data-row-num aria-hidden="true">1</span>
                            <div class="uit-row-apogee" data-field>
                                <label class="uit-row-field-label" data-for-col="apogee">N° Apogée <span class="visually-hidden">de l'étudiant <span data-row-label-num>1</span></span></label>
                                <input type="text" class="form-control" data-col="apogee" required inputmode="numeric" autocomplete="off" placeholder="Ex. : 20231456">
                            </div>
                            <div class="uit-row-name" data-field>
                                <label class="uit-row-field-label" data-for-col="name">Nom &amp; Prénom <span class="visually-hidden">de l'étudiant <span data-row-label-num>1</span></span></label>
                                <input type="text" class="form-control" data-col="name" required autocomplete="off" placeholder="Nom et prénom">
                            </div>
                            <button type="button" class="btn btn-light-outline uit-row-remove" data-remove-row>
                                <i class="fa fa-trash-can" aria-hidden="true"></i>
                            </button>
                        </li>
                    </template>
                </div>
            </section>

            {{-- 3. Justification --}}
            <section class="uit-section" aria-labelledby="section-justification">
                <div class="uit-section-header">
                    <span class="uit-section-step" aria-hidden="true">3</span>
                    <div>
                        <h2 id="section-justification">Justification</h2>
                        <p>Ce texte apparaît tel quel sur le document.</p>
                    </div>
                </div>
                <div class="uit-section-body" data-field>
                    <div class="d-flex justify-content-between align-items-baseline gap-2">
                        <label class="form-label" for="mtf">Raison du retard <span class="uit-req" aria-hidden="true">*</span></label>
                        <span class="uit-char-counter" id="mtf-count">0 caractère</span>
                    </div>
                    <textarea name="mtf" id="mtf" rows="4" class="form-control" required data-char-counter="mtf-count"
                        aria-describedby="mtf-help mtf-count"
                        placeholder="Ex. : Dossier reçu après la clôture des inscriptions suite à un retard de transmission du relevé de notes."></textarea>
                    <div class="form-text" id="mtf-help">Expliquez brièvement pourquoi l'inscription n'a pas été faite dans les délais.</div>
                </div>
            </section>

            {{-- Sticky actions --}}
            <div class="uit-actionbar">
                <div class="uit-actionbar-inner">
                    <button type="button" class="btn btn-light-outline" data-reset="pdfForm">
                        <i class="fa fa-rotate-left me-1" aria-hidden="true"></i> <span class="uit-btn-label">Réinitialiser</span>
                    </button>
                    <p class="uit-actionbar-hint">Vérifiez l'aperçu avant de télécharger le document.</p>
                    <button type="button" id="generatePdfBtn" class="btn btn-primary">
                        <i class="fa fa-eye me-1" aria-hidden="true"></i> Aperçu du PDF
                    </button>
                </div>
            </div>
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_inscription_annee_anterieure_{{ now()->format('Y-m-d') }}.pdf" />
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/forms.js') }}?v={{ filemtime(public_path('assets/js/forms.js')) }}"></script>
@endpush
