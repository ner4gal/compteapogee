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

        .reference {
            position: fixed;
            top: -35mm;
            left: 0;
            z-index: 2;
        }

        .title {
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 2px 0;
            word-wrap: break-word;
        }

        p {
            margin: 3px 0;
            word-wrap: break-word;
        }

        .reason-box {
            border: 1px solid black;
            padding: 8px;
            margin-top: 10px;
            min-height: 90px;
        }

        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }

        .signature-table th,
        .signature-table td {
            border: 1px solid black;
            text-align: center;
            padding: 5px;
        }

        .signature-table td {
            height: 80px;
        }

        .signature-container {
            /* In the flow after the content (it used to be pinned to the bottom of the page
               and could cover the end of a long list); kept on one page. */
            margin-top: 8mm;
            width: 100%;
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <img src="{{ public_path('images/background.png') }}" class="background">

    <div class="reference">réf : APOGEE-007</div>

    <div class="content">
        <div>&nbsp; &nbsp;</div>

        <div class="title">Demande de fermeture definitive de compte APOGEE</div>

        <table class="info-table">
            <tr>
                <td><strong>Etablissement :</strong> {{ $data['etablissement'] }}</td>
                <td style="text-align: right;"><strong>Date de la demande :</strong> {{ $data['date_demande'] }}</td>
            </tr>
        </table>

        <p><strong>Fonction :</strong> {{ $data['fonction'] }}</p>
        <p><strong>Nom & Prénom :</strong> {{ $data['nom_prenom'] }}</p>
        <p><strong>Username APOGEE :</strong> {{ $data['username_apogee'] }}</p>

        <p style="margin-top: 10px;"><strong>Pourquoi vous avez besoin de fermer definitivement le compte :</strong></p>
        <div class="reason-box">
            {{ $data['motif_verrouillage'] }}
        </div>

        <div class="signature-container">
            <table class="signature-table">
                <thead>
                    <tr>
                        <th>Avis du demandeur</th>
                        <th>Avis du responsable administratif</th>
                        <th>Avis du Chef d'établissement</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
