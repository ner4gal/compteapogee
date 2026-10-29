<?php

namespace App\Http\Requests;

class StoreDoctoratInscriptionRequest extends PdfFormRequest
{
    public function rules(): array
    {
        return [
            'etbl' => 'required|string|max:255',
            'ced' => 'required|string|max:255',
            'dateDM' => 'required|date',
            'nomPrenom' => 'required|string|max:255',
            'date1Ins' => 'required|string|max:255',
            'CIN' => 'required|string|max:255',
            'CNE' => 'required|string|max:255',
            'tel' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'NumApogee' => 'required|string|max:255',
            'FormationDoctorale' => 'required|string|max:255',
            'StructureRecherche' => 'required|string|max:255',
            'DirThese' => 'required|string|max:255',
            'aneINS' => 'required|string|max:255',
            'nrtDM' => 'required|string|max:255',
            'mtf' => 'required|string',
        ];
    }

    public function attributes(): array
    {
        return [
            'etbl' => 'Etablissement',
            'ced' => 'CED',
            'dateDM' => 'Date de la demande',
            'nomPrenom' => 'Nom & Prénom',
            'date1Ins' => 'Date de la 1ère inscription',
            'CIN' => 'CIN',
            'CNE' => 'CNE',
            'tel' => 'Numéro de téléphone',
            'email' => 'Email institutionnel',
            'NumApogee' => 'N° Apogée',
            'FormationDoctorale' => 'Formation doctorale',
            'StructureRecherche' => 'Structure de recherche',
            'DirThese' => 'Directeur de thèse',
            'aneINS' => "Année d'inscription concernée",
            'nrtDM' => 'Nature de la demande',
            'mtf' => 'Raison du retard',
        ];
    }
}
