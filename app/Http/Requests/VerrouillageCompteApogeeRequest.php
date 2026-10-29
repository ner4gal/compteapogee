<?php

namespace App\Http\Requests;

class VerrouillageCompteApogeeRequest extends PdfFormRequest
{
    public function rules(): array
    {
        return [
            'etablissement' => 'required|string|max:255',
            'date_demande' => 'required|date',
            'fonction' => 'required|string|max:255',
            'nom_prenom' => 'required|string|max:255',
            'username_apogee' => 'required|string|max:255',
            'motif_verrouillage' => 'required|string',
        ];
    }

    public function attributes(): array
    {
        return array_merge(parent::attributes(), [
            'etablissement' => 'Etablissement',
            'date_demande' => 'Date de la demande',
            'fonction' => 'Fonction',
            'nom_prenom' => 'Nom & Prénom',
            'username_apogee' => "Nom d'utilisateur APOGEE",
            'motif_verrouillage' => 'Motif de la fermeture',
        ]);
    }
}
