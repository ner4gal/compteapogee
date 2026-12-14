<?php

/*
|--------------------------------------------------------------------------
| Catalogue of the administrative demands
|--------------------------------------------------------------------------
|
| Single source for the navigation (header menu and mobile sidebar), the
| page headers and the dashboard cards. "route" is the name of the page that
| shows the form; "icon" is a Font Awesome 6 class.
|
*/

return [

    'categories' => [
        [
            'key' => 'inscriptions',
            'label' => 'Inscriptions',
            'icon' => 'fa-user-graduate',
            'items' => [
                [
                    'route' => 'inscription-annee-anterieure',
                    'label' => 'Inscription administrative (Licence / Master)',
                    'short' => 'Inscription Licence / Master',
                    'icon' => 'fa-user-plus',
                    'description' => "Inscrire un ou plusieurs étudiants à une année universitaire antérieure.",
                ],
                [
                    'route' => 'doctorat.inscription.show',
                    'label' => 'Inscription administrative (Doctorat)',
                    'short' => 'Inscription Doctorat',
                    'icon' => 'fa-graduation-cap',
                    'description' => "Inscrire un doctorant à une année universitaire antérieure.",
                ],
                [
                    'route' => 'annulation.inscription.form',
                    'label' => "Annulation d'inscription",
                    'short' => "Annulation d'inscription",
                    'icon' => 'fa-user-xmark',
                    'description' => "Annuler l'inscription administrative d'étudiants pour une année antérieure.",
                ],
            ],
        ],
        [
            'key' => 'notes',
            'label' => 'Notes & résultats',
            'icon' => 'fa-clipboard-check',
            'items' => [
                [
                    'route' => 'insertion.resultat.etudiant',
                    'label' => 'Résultats par étudiant',
                    'short' => 'Résultats par étudiant',
                    'icon' => 'fa-user-pen',
                    'description' => "Insérer ou modifier les notes d'un étudiant pour une année antérieure.",
                ],
                [
                    'route' => 'insertion.module.form',
                    'label' => 'Résultats par module',
                    'short' => 'Résultats par module',
                    'icon' => 'fa-table-list',
                    'description' => "Insérer ou modifier les notes de plusieurs étudiants pour un module.",
                ],
                [
                    'route' => 'calcul.notes.show',
                    'label' => 'Calcul des notes',
                    'short' => 'Calcul des notes',
                    'icon' => 'fa-calculator',
                    'description' => "Demander le calcul des notes d'un étudiant pour des semestres antérieurs.",
                ],
                [
                    'route' => 'suppression.note.etudiant.form',
                    'label' => 'Suppression de notes',
                    'short' => 'Suppression de notes',
                    'icon' => 'fa-eraser',
                    'description' => "Supprimer des notes enregistrées pour une année antérieure.",
                ],
            ],
        ],
        [
            'key' => 'compte',
            'label' => 'Compte APOGEE',
            'icon' => 'fa-id-badge',
            'items' => [
                [
                    'route' => 'compte-fonctionnel-apogee.show',
                    'label' => 'Compte fonctionnel APOGEE',
                    'short' => 'Compte fonctionnel',
                    'icon' => 'fa-key',
                    'description' => "Demander la création ou la modification d'un compte APOGEE.",
                ],
                [
                    'route' => 'verrouillage.compte.apogee.form',
                    'label' => 'Fermeture définitive de compte',
                    'short' => 'Fermeture de compte',
                    'icon' => 'fa-lock',
                    'description' => "Demander la fermeture définitive d'un compte APOGEE.",
                ],
            ],
        ],
    ],

    // Values are stored as-is in the demands: do not rename them.
    'etablissements' => [
        'Faculté des Langues des Lettres et des Arts',
        'Faculté des Sciences Humaines et Sociales',
        'Faculté des Sciences',
        "Faculté d'Economie et de Gestion",
        'Faculté des Sciences Juridiques et Politiques',
        'Ecole Nationale de Commerce et de Gestion',
        'Ecole Nationale des Sciences Appliquées',
        'Ecole Supérieure de Technologie',
        'Ecole Nationale Supérieure de Chimie',
        "Ecole Supérieure d'Education et de Formation",
        'Institut des Métiers de Sport',
    ],

    // Values are stored as-is in the demands: do not rename them.
    'cycles' => [
        'Licence', 'Master', 'Lus', 'Mus', 'DUT', 'Classe préparatoire ENCG',
        'Classe préparatoire Cycle Ingénieur', 'Cycle Ingénieur', 'Diplome ENCG',
    ],

    // How each stored status is shown to the user (badge label + colour).
    'statuts' => [
        'En attente' => ['label' => 'En attente', 'tone' => 'warning', 'icon' => 'fa-hourglass-half'],
        'Traitement en cours' => ['label' => 'Traitement en cours', 'tone' => 'info', 'icon' => 'fa-spinner'],
        'Traité' => ['label' => 'Traité', 'tone' => 'success', 'icon' => 'fa-circle-check'],
        'Approuvé' => ['label' => 'Traité', 'tone' => 'success', 'icon' => 'fa-circle-check'],
        'Rejeté' => ['label' => 'Refusé', 'tone' => 'danger', 'icon' => 'fa-circle-xmark'],
        'Refusé' => ['label' => 'Refusé', 'tone' => 'danger', 'icon' => 'fa-circle-xmark'],
        // APOGEE account access (profile)
        'Accès accordé' => ['label' => 'Accès accordé', 'tone' => 'success', 'icon' => 'fa-circle-check'],
        'Accès refusé' => ['label' => 'Accès refusé', 'tone' => 'danger', 'icon' => 'fa-circle-xmark'],
    ],

    // Shown in a toast after the user downloads a generated PDF.
    // TODO: wording to be confirmed by the APOGEE service.
    'pdf_next_step' => "Imprimez le document, faites-le signer puis déposez-le auprès du service APOGEE.",

];
