@php
  $etablissements = [
    'FLLA' => "Faculté des Langues des Lettres et des Arts",
    'FSHS' => "Faculté des Sciences Humaines et Sociales",
    'FS' => "Faculté des Sciences",
    'FEG' => "Faculté d'Economie et de Gestion",
    'FSJP' => "Faculté des Sciences Juridiques et Politiques",
    'ENCG' => "Ecole Nationale de Commerce et de Gestion",
    'ENSA' => "Ecole Nationale des Sciences Appliquées",
    'EST' => "Ecole Supérieure de Technologie",
    'ENSC' => "Ecole Nationale Supérieure de Chimie",
    'ESEF' => "Ecole Supérieure de l'Education et de la Formation ",
    'IMS' => "Institut des Métiers de Sport",
  ];
@endphp

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <style>
        @page {
            size: A4;
            /* Space for the logos (top) and the address footer (bottom) of the background,
               reserved on every page so long lists never run under them. */
            margin: 40mm 20mm 28mm 20mm;
        }


        .checkbox {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 1.2px solid #000;
            text-align: center;
            line-height: 12px;
            font-size: 11px;
            font-weight: bold;
            margin-right: 5px;
            vertical-align: middle;
            color: green;
        }

        .checkbox .checkmark {
            font-size: 25px;
            /* Make ✓ bigger */
            line-height: 14px;
            color: green;
            font-weight: bold;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            word-wrap: break-word;
        }

        .background {
            /* Fixed elements are placed relative to the page content area: pull the
               background back to the page edges. */
            position: fixed;
            top: -40mm;
            left: -20mm;
            width: 210mm;
            height: 297mm;
            z-index: -1;
        }

        .content {
            position: relative;
            z-index: 1;
        }

        /* Never split a table row across two pages. */
        tr {
            page-break-inside: avoid;
        }

        .title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 2px 0;
        }

        p {
            margin: 3px 0;
        }

        .section-title {
            font-weight: bold;
            margin-top: 10px;
        }



        .signature-table th {
            padding: 0px;
            border: 1px solid black;
        }

        .signature-table1 th {
            padding: 0px;
            border: 1px solid black;
        }


        .signature-small {
            font-size: 11px;
            font-weight: normal;
        }


        .signature-table1 {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .signature-table1 td {
            border: 1px solid black;
            text-align: center;
            padding: 12px;
            height: 80px;
            word-wrap: break-word;
        }

        .signature-small1 {
            font-size: 11px;
            font-weight: normal;
        }

        .signature-table1 thead th {
            padding: 0px 0px;
            margin: 0%;
            font-weight: bold;
        }

        .checkmark {
            color: green;
            font-weight: bold;
            font-size: 14px;
        }

        .crossmark {
            color: red;
            font-weight: bold;
            font-size: 14px;
        }

        .privileges-table,
        .privileges-table td {
            border: 1px solid #000;
            border-collapse: collapse;
            padding: 8px;
            vertical-align: middle;
        }

        .privilege-section-title {
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <img src="{{ public_path('images/background.png') }}" class="background">
    <div class=""> &nbsp; &nbsp; </div>

    <div class="content">
        <div class="title">Demande de Modification d’un compte fonctionnel
            d'accès a l'applicatif d'APOGEE
        </div>
        <div class=""> &nbsp; &nbsp; </div>
        <table class="info-table">
            <tr>
                <td><strong>Etablissement :</strong> {{ $data['etbl'] }}</td>
                <td style="text-align: right;"><strong>Date de la demande :</strong> {{ $data['dateDM'] }}</td>
            </tr>
        </table>

        <p><strong>Nom & Prénom :</strong> {{ $data['nomPrenomUser'] }}</p>
        <p><strong>Nom d'utilisateur APOGÉE :</strong> {{ $data['userName'] }}</p>
        <p><strong>Fonction :</strong> {{ $data['fonction'] }}</p>
        <p><strong>Téléphone :</strong> {{ $data['tele'] }}</p>
        <p><strong>Adresse MAC :</strong> {{ $data['mac'] }}</p>

        <div class="section-title">Centres sélectionnés</div>
        <div class=""> &nbsp;</div>
        <p><strong>Centre de gestion :</strong> {{ implode(', ', $data['centre_gestion']) }}</p>
        <p><strong>Centre de traitement :</strong> {{ implode(', ', $data['centre_traitement']) }}</p>
        <p><strong>Centre d'inscription pédagogique :</strong>
            {{ implode(', ', $data['centre_inscription_pedagogique']) }}</p>
        <p><strong>Centre d'incompatibilité :</strong> {{ implode(', ', $data['centre_incompatibilite']) }}</p>
        {{-- ✅ New section only if "Présidence de l'Université Ibn Tofail" --}}
        @if(trim($data['etbl']) === "Présidence de l'Université Ibn Tofail")
    <p><strong>Composantes sélectionnées :</strong> 
        {{ !empty($data['composante']) ? implode(', ', $data['composante']) : 'Aucune' }}
    </p>
@endif
        <p class="privilege-section-title">Privilèges du Compte Utilisateur d’APOGÉE par domaine</p>
        <table class="privileges-table">
            <tr>
                <td>
                    <span class="checkbox">@if($data['p2']) <span class="checkmark">✓</span> @endif</span> Inscription
                    Pédagogique
                </td>
                <td>
                    <span class="checkbox">@if($data['p1']) <span class="checkmark">✓</span> @endif</span> Inscription
                    Administrative
                </td>
            </tr>
            <tr>
                <td>
                    <span class="checkbox">@if($data['p3']) <span class="checkmark">✓</span> @endif</span> Résultat
                </td>
                <td>
                    <span class="checkbox">@if($data['p4']) <span class="checkmark">✓</span> @endif</span> Structure des
                    enseignements
                </td>
            </tr>
            <tr>
                <td>
                    <span class="checkbox">@if($data['p6']) <span class="checkmark">✓</span> @endif</span> Modalités de
                    contrôle des connaissances
                </td>
                <td>
                    <span class="checkbox">@if($data['p5']) <span class="checkmark">✓</span> @endif</span> Dossier
                    Étudiant
                </td>
            </tr>
            <tr>
                <td>
                    <span class="checkbox">@if($data['p7']) <span class="checkmark">✓</span> @endif</span> Épreuves
                </td>
                <td>
                    <span class="checkbox">@if($data['p8']) <span class="checkmark">✓</span> @endif</span> Théses HDR
                </td>
            </tr>
        </table>

        <p class="privilege-section-title">
            Demande d’accès à certaines fonctionnalités réservée au responsable APOGÉE de l’établissement :
        </p>
        <p>Avancement de délibération: (Ouverture et Fermeture de la session)</p>

        <table class="privileges-table">
            <tr>
                <td style="text-align: center;">
                    <span class="checkbox">@if($data['p9'] === 'T') <span class="checkmark">✓</span> @endif</span>
                    <strong>T</strong>
                </td>
                <td style="text-align: center;">
                    <span class="checkbox">@if($data['p9'] === 'A') <span class="checkmark">✓</span> @endif</span>
                    <strong>A</strong>
                </td>
            </tr>
        </table>


        <table class="signature-table1" style="margin-top: 30px;">
            <thead>
                <tr>
                    <th>Responsable Administratif</th>
                    <th>Avis du Chef Service &nbsp; </th>
                    <th>
    {{ trim($data['etbl']) === "Présidence de l'Université Ibn Tofail" ? "Avis du Chef de division" : "Avis du Chef d'établissement" }}
                    </th>
                    <th>Avis du Président de l’Université</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
</body>

</html>