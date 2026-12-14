{{-- APOGEE account request form (création / modification). Posts to generate.doc or
     DommendModification.doc; both save the user's APOGEE profile and set its access back to
     "Traitement en cours", hence the confirmation for users who already have access.

     $action, $profile (ApogeeUser|null), $withNature (bool), $actionLabel, $filename --}}
@php
    $profile = $profile ?? null;
    $apogee = config('apogee');
    $stored = (array) ($profile->privileges_apogee ?? []);
    $p9 = $profile->responsable_apogee_access ?? '';
    $p9 = is_array($p9) ? ($p9[0] ?? '') : $p9;
    $multiHelp = 'Tapez pour rechercher ; plusieurs choix possibles.';
    // Whatever the form shows, the request overwrites the current user's own profile.
    $current = $profile ?? \App\Models\ApogeeUser::where('email', auth()->user()->email)->first();
    $confirm = ($current && $current->acces_apogee_statut === 'Accès accordé')
        ? "Cette demande remplace votre profil APOGEE actuel : votre accès repassera « Traitement en cours » jusqu'à sa validation par le service APOGEE. Continuer ?"
        : null;
@endphp

<div class="uit-container">
    @if ($confirm)
        <div class="uit-callout" role="note">
            <i class="fa fa-triangle-exclamation" aria-hidden="true"></i>
            <div>
                <strong>Votre accès APOGEE est actif.</strong>
                Générer cette demande enregistre le nouveau profil : votre accès repasse « Traitement en cours » jusqu'à sa validation.
            </div>
        </div>
    @endif

    <form id="pdfForm" action="{{ $action }}" method="POST" novalidate data-uit-form
        @if ($confirm) data-confirm="{{ $confirm }}" @endif>
        @csrf
        <x-form.required-note />

        <x-form.section step="1" title="Demande" description="Établissement de rattachement du compte.">
            <div class="row g-4">
                <x-form.select name="etbl" label="Établissement" :options="array_values($apogee['etablissements'])" :value="$profile->etablissement ?? null"
                    col="col-md-8" searchable remember="etablissement-apogee" placeholder="Rechercher un établissement…" />
                <x-form.date :value="$profile ? optional($profile->created_at)->format('Y-m-d') : null" />
                <div class="col-12 d-none" data-composantes>
                    <div class="row">
                        <x-form.select name="composante[]" id="composante" label="Composantes" col="col-12" :required="false"
                            :options="collect($apogee['etablissements'])->except('PRES')->all()" multiple searchable
                            placeholder="Choisir les composantes…" help="Pour un compte de la Présidence : les établissements concernés." />
                    </div>
                </div>
                @if ($withNature ?? false)
                    <x-form.choices name="demNTR" legend="Nature de la demande" :options="[
                        ['id' => 'demCreation', 'value' => 'Création', 'title' => 'Création d\'un compte', 'help' => 'Premier accès à APOGEE.'],
                        ['id' => 'demModification', 'value' => 'Modification', 'title' => 'Modification d\'un compte', 'help' => 'Changer les centres ou les privilèges.'],
                    ]" />
                @endif
            </div>
        </x-form.section>

        <x-form.section step="2" title="Demandeur" description="La personne qui utilisera le compte.">
            <div class="row g-4">
                <x-form.input name="nomPrenomUser" label="Nom et prénom du demandeur" :value="$profile->nom_prenom ?? auth()->user()->name" placeholder="Ex. : Benali Youssef" />
                <x-form.input name="fonction" label="Fonction" :value="$profile->fonction ?? null" placeholder="Ex. : Gestionnaire de scolarité" />
                <x-form.input name="userName" label="Nom d'utilisateur APOGEE" :value="$profile->nom_utilisateur_apogee ?? null" placeholder="Ex. : y.benali"
                    help="Identifiant souhaité (création) ou actuel (modification)." />
                <x-form.input name="tele" type="tel" label="Téléphone" :value="$profile->telephone ?? null" placeholder="Ex. : 06 12 34 56 78" inputmode="tel" />
                <x-form.input name="mac" label="Adresse MAC de l'ordinateur" :value="$profile->mac_address ?? null" placeholder="Ex. : 00-1A-2B-3C-4D-5E"
                    help="Sous Windows : tapez « getmac » dans l'invite de commandes (colonne Adresse physique)." />
            </div>
        </x-form.section>

        <x-form.section step="3" title="Centres" description="Les centres APOGEE auxquels le compte doit avoir accès.">
            <div class="row g-4">
                <x-form.select name="centre_gestion[]" id="centre_gestion" label="Centres de gestion" :options="$apogee['centres_gestion']"
                    :value="(array) ($profile->centre_gestion ?? [])" multiple searchable :required="false" placeholder="Choisir un ou plusieurs centres…" :help="$multiHelp" />
                <x-form.select name="centre_traitement[]" id="centre_traitement" label="Centres de traitement" :options="$apogee['centres_traitement']"
                    :value="(array) ($profile->centre_traitement ?? [])" multiple searchable :required="false" placeholder="Choisir un ou plusieurs centres…" :help="$multiHelp" />
                <x-form.select name="centre_inscription_pedagogique[]" id="centre_inscription_pedagogique" label="Centres d'inscription pédagogique"
                    :options="$apogee['centres_inscription_pedagogique']" :value="(array) ($profile->centre_inscription_pedagogique ?? [])"
                    multiple searchable :required="false" placeholder="Choisir un ou plusieurs centres…" :help="$multiHelp" />
                <x-form.select name="centre_incompatibilite[]" id="centre_incompatibilite" label="Centres d'incompatibilité"
                    :options="$apogee['centres_incompatibilite']" :value="(array) ($profile->centre_incompatibilite ?? [])"
                    multiple searchable :required="false" placeholder="Choisir un ou plusieurs centres…" :help="$multiHelp" />
            </div>
        </x-form.section>

        <x-form.section step="4" title="Privilèges" description="Les fonctionnalités APOGEE autorisées pour ce compte.">
            <div class="row g-4">
                <div class="col-12">
                    <fieldset class="uit-fieldset">
                        <legend class="form-label">Privilèges du compte</legend>
                        <div class="uit-options uit-options-compact uit-options-wide">
                            @foreach ($apogee['privileges'] as $key => [$label, $storedLabel])
                                <div class="uit-option">
                                    <input type="checkbox" name="{{ $key }}" id="{{ $key }}" value="✅" @checked(in_array($storedLabel, $stored, true))>
                                    <label for="{{ $key }}">
                                        <span class="uit-option-radio is-checkbox" aria-hidden="true"></span>
                                        <span class="uit-option-title">{{ $label }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </fieldset>
                </div>
                <x-form.choices name="p9" legend="Avancement de délibération (responsable APOGEE)" compact :value="$p9"
                    help="Fonctionnalités réservées au responsable APOGEE (ouverture et fermeture de la session)." :options="[
                        ['id' => 'radioNone', 'value' => '', 'title' => 'Aucun'],
                        ['id' => 'radioT', 'value' => 'T', 'title' => 'T'],
                        ['id' => 'radioA', 'value' => 'A', 'title' => 'A'],
                    ]" />
            </div>
        </x-form.section>

        <x-form.actionbar :label="$actionLabel ?? 'Aperçu du PDF'" />
    </form>
</div>

<x-pdf-preview-modal :filename="$filename" />

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('pdfForm');
            var etbl = document.getElementById('etbl');
            var box = form.querySelector('[data-composantes]');
            var presidence = @json(config('apogee.presidence'));

            // "Composantes" only applies to an account of the Présidence.
            function toggleComposantes() {
                var show = etbl.value.trim() === presidence.trim();
                box.classList.toggle('d-none', !show);
                if (!show) {
                    jQuery('#composante').val(null).trigger('change.select2');
                }
            }
            jQuery(etbl).on('change', toggleComposantes);
            toggleComposantes();

            // Saving the request changes the access status: ask first when access is active.
            form.addEventListener('pdfpreview:beforesubmit', function (event) {
                if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
                    event.preventDefault();
                }
            });
        });
    </script>
@endpush
