@extends('layouts.app')

@section('title', "Demande d'ouverture ou de modification d'un compte APOGEE")

@section('page_header')
    @include('partials.page-header')
@endsection

@php
    $centresGestion = [
        'GLA' => 'Cent Gestion Lic fac Langue, litt,art / GLA', 'FCC' => 'Centre Gestion FC ENCG / FCC',
        'MGA' => 'Centre Gestion Master F Lang Lettre Arts / MGA', 'MGL' => 'Centre Gestion Master F Sc Hum Sociale / MGL',
        'CGC' => 'Centre Géstion ENCG / CGC', 'CGA' => 'Centre de Gestion ENSA Kenitra / CGA', 'GST' => 'Centre de Gestion EST Kenitra / GST',
        'ECG' => 'Centre de Gestion Ecole Nat Sup Chimie K / ECG', 'CFC' => 'Centre de Gestion formation Continu F.Sc / CFC',
        'MGJ' => 'Centre de GestionMaster F Sc JuridiquesP / MGJ', 'CGK' => 'Centre de Géstion Central de Kénitra / CGK',
        'CDD' => 'Centre de gestion CED Droit, Eco Gestion / CDD', 'CDS' => 'Centre de gestion CED Science / CDS',
        'CGE' => 'Centre de gestion Ecole Sup Edu Form Ken / CGE', 'CDN' => 'Centre de gestion doctorat ENCG / CDN',
        'CDF' => 'Centre de gestion doctorat ESEF / CDF', 'CDA' => 'Centre de gestion doctorat LANG / CDA',
        'CGL' => 'Centre de géstion Fac. Sc Hum Sociales / CGL', 'MGD' => 'Centre de géstion Mast F.Sc.Eco.Ges / MGD',
        'CGS' => 'Centre de géstion de la fac des Sciences / CGS', 'CMS' => 'Centre de géstion des Métiers de Sport / CMS',
        'CGD' => 'Centre de géstion fac.Sc.Eco.Ges / CGD', 'CGJ' => 'Centre gestion FacSc Juridique Politique / CGJ',
        'CDE' => 'Centre étude doctorale ENSA / CDE', 'CDL' => 'Centre de gestion CED Lettres et sc.Huma / CDL',
    ];
    $centresTraitement = [
        'CTL' => 'CT ScHumS / CTL', 'CTK' => 'CT DOC ENCG / CTK', 'CTG' => 'CTGéstion / CTG', 'NDD' => 'CTN Doc FD / NDD',
        'NDL' => 'CTN Doc Lt / NDL', 'NDS' => 'CTN Doc Sc / NDS', 'TDE' => 'CTN DocESE / TDE', 'TDL' => 'CTN DocLan / TDL',
        'NDR' => 'CTN Droit / NDR', 'NSE' => 'CTN ESEFK / NSE', 'NST' => 'CTN EST K / NST', 'NFC' => 'CTN FC ENC / NFC',
        'NFS' => 'CTN FC Sci / NFS', 'TSP' => 'CTN IMSpor / TSP', 'CTH' => 'CTN Lang / CTH', 'TLA' => 'CTN LicLan / TLA',
        'NMH' => 'CTN M Lang / NMH', 'NML' => 'CTN M Lett / NML', 'MDR' => 'CTN MS Dro / MDR', 'MTD' => 'CTN Mas FD / MTD',
        'TMA' => 'CTN MasLan / TMA', 'CTN' => 'CTN Univ / CTN', 'CTC' => 'CTN_ENCG / CTC', 'CTA' => 'CTN_ENSA / CTA',
        'CEC' => 'CTN_ENSC / CEC', 'CTS' => 'CTSciences / CTS', 'CTE' => 'CT_NSA_DOC / CTE',
    ];
    $centresInscription = [
        'MPD' => 'Centre Inscrip pédag Mast FSJES / MPD', 'PMS' => 'Centre Inscrip pédagog Mét Sport / PMS',
        'PFC' => 'Centre Inscript pédag ForConti ENCG / PFC', 'PFS' => 'Centre Inscript pédag ForConti Fac. Scien / PFS',
        'PLJ' => 'Centre Inscript pédag Lic Jurd / PLJ', 'PLA' => 'Centre Inscript pédag Lic fac lang art / PLA',
        'PMA' => 'Centre Inscript pédag Mas LLA / PMA', 'PML' => 'Centre Inscript pédag Mast F SHS / PML',
        'PMJ' => 'Centre Inscript pédag Mast Jurd / PMJ', 'PDF' => 'Centre Inscription pédagogique Droit Fra / PDF',
        'CPC' => 'Centre Inscription pédagogique ENCG / CPC', 'CPA' => 'Centre Inscription pédagogique ENSAK / CPA',
        'PET' => 'Centre Inscription pédagogique EST / PET', 'CPL' => 'Centre Inscription pédagogique Fac. SHS / CPL',
        'CPD' => 'Centre Inscription pédagogique Fac.SJE / CPD', 'CP' => 'Centre Inscription pédagogique Fac. Scien / CP',
        'CPK' => 'Centre Inscription pédagogique Kénitra / CPK', 'PEC' => 'Centre inscrip pédag Ecole Nat Sup Chimi / PEC',
        'PEE' => 'Centre inscrip pédag Ecole Sup Edu Form / PEE',
    ];
    $centresIncompatibilite = [
        'CIE_FLLA' => "Centre d'Incompatibilié FLLA / CIE_FLLA", 'CIE_ENCG' => "Centre d'Incompatibilié d'Epreuves ENCG / CIE_ENCG",
        'CIE_ENSC' => "Centre d'Incompatibilié d'Epreuves ENSC / CIE_ENSC", 'CIE_ESFE' => "Centre d'Incompatibilié d'Epreuves ESEF / CIE_ESFE",
        'CIE_ESTK' => "Centre d'Incompatibilié d'Epreuves ESTK / CIE_ESTK", 'CIE_SCIENC' => "Centre d'Incompatibilié d'Epreuves Scien / CIE_SCIENC",
        'CIE_DROIT' => "Centre d'incompatibilité Fac Sciences Ju / CIE_DROIT", 'CIE_ENSA' => "Centre d'incompatibilité d'Epreuves ENSA / CIE_ENSA",
        'CIE_ECONOM' => "Centre d'incompatibilité d'Epreuves Econ / CIE_ECONOM", 'CIE_LETTRE' => "Centre d'incompatibilité d'Epreuves Lett / CIE_LETTRE",
    ];
    // p1…p8 are separate checkboxes (value "✅"), p8 is "Thèses HDR" as in the backend and the PDF.
    $privileges = [
        'p1' => 'Inscription Administrative', 'p2' => 'Inscription Pédagogique', 'p3' => 'Résultat',
        'p4' => 'Structure des enseignements', 'p5' => 'Dossier Étudiant', 'p6' => 'Modalités de contrôle des connaissances',
        'p7' => 'Épreuves', 'p8' => 'Thèses HDR',
    ];
    $multiHelp = 'Tapez pour rechercher ; plusieurs choix possibles.';
@endphp

@section('content')
    <div class="uit-container">
        <form id="pdfForm" action="{{ route('generate.doc') }}" method="POST" novalidate data-uit-form>
            @csrf
            <x-form.required-note />

            <x-form.section step="1" title="Demande" description="Établissement et type de demande.">
                <div class="row g-4">
                    <x-form.select name="etbl" label="Établissement" :options="config('demandes.etablissements')" col="col-md-8"
                        searchable remember="etablissement" placeholder="Rechercher un établissement…" />
                    <x-form.date />
                    <x-form.choices name="demNTR" legend="Nature de la demande" :options="[
                        ['id' => 'demCreation', 'value' => 'Création', 'title' => 'Création d\'un compte', 'help' => 'Premier accès à APOGEE.'],
                        ['id' => 'demModification', 'value' => 'Modification', 'title' => 'Modification d\'un compte', 'help' => 'Changer les centres ou les privilèges.'],
                    ]" />
                </div>
            </x-form.section>

            <x-form.section step="2" title="Demandeur" description="La personne qui utilisera le compte.">
                <div class="row g-4">
                    <x-form.input name="nomPrenomUser" label="Nom et prénom du demandeur" placeholder="Ex. : Benali Youssef" />
                    <x-form.input name="fonction" label="Fonction" placeholder="Ex. : Gestionnaire de scolarité" />
                    <x-form.input name="userName" label="Nom d'utilisateur APOGEE" placeholder="Ex. : y.benali"
                        help="Identifiant souhaité (création) ou actuel (modification)." />
                    <x-form.input name="tele" type="tel" label="Téléphone" placeholder="Ex. : 06 12 34 56 78" inputmode="tel" />
                    <x-form.input name="mac" label="Adresse MAC de l'ordinateur" placeholder="Ex. : 00-1A-2B-3C-4D-5E"
                        help="Sous Windows : tapez « getmac » dans l'invite de commandes (colonne Adresse physique)." />
                </div>
            </x-form.section>

            <x-form.section step="3" title="Centres" description="Les centres APOGEE auxquels le compte doit avoir accès.">
                <div class="row g-4">
                    <x-form.select name="centre_gestion[]" id="centre_gestion" label="Centres de gestion" :options="$centresGestion"
                        multiple searchable :required="false" placeholder="Choisir un ou plusieurs centres…" :help="$multiHelp" />
                    <x-form.select name="centre_traitement[]" id="centre_traitement" label="Centres de traitement" :options="$centresTraitement"
                        multiple searchable :required="false" placeholder="Choisir un ou plusieurs centres…" :help="$multiHelp" />
                    <x-form.select name="centre_inscription_pedagogique[]" id="centre_inscription_pedagogique" label="Centres d'inscription pédagogique"
                        :options="$centresInscription" multiple searchable :required="false" placeholder="Choisir un ou plusieurs centres…" :help="$multiHelp" />
                    <x-form.select name="centre_incompatibilite[]" id="centre_incompatibilite" label="Centres d'incompatibilité"
                        :options="$centresIncompatibilite" multiple searchable :required="false" placeholder="Choisir un ou plusieurs centres…" :help="$multiHelp" />
                </div>
            </x-form.section>

            <x-form.section step="4" title="Privilèges" description="Les fonctionnalités APOGEE autorisées pour ce compte.">
                <div class="row g-4">
                    <div class="col-12">
                        <fieldset class="uit-fieldset">
                            <legend class="form-label">Privilèges du compte</legend>
                            <div class="uit-options uit-options-compact uit-options-wide">
                                @foreach ($privileges as $key => $label)
                                    <div class="uit-option">
                                        <input type="checkbox" name="{{ $key }}" id="{{ $key }}" value="✅">
                                        <label for="{{ $key }}">
                                            <span class="uit-option-radio is-checkbox" aria-hidden="true"></span>
                                            <span class="uit-option-title">{{ $label }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                    </div>
                    <x-form.choices name="p9" legend="Avancement de délibération (responsable APOGEE)" compact value=""
                        help="Fonctionnalités réservées au responsable APOGEE (ouverture et fermeture de la session)." :options="[
                            ['id' => 'radioNone', 'value' => '', 'title' => 'Aucun'],
                            ['id' => 'radioT', 'value' => 'T', 'title' => 'T'],
                            ['id' => 'radioA', 'value' => 'A', 'title' => 'A'],
                        ]" />
                </div>
            </x-form.section>

            <x-form.actionbar />
        </form>
    </div>

    <x-pdf-preview-modal filename="demande_compte_apogee_{{ now()->format('Y-m-d') }}.pdf" />
@endsection
