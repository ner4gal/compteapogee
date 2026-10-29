<?php

namespace App\Http\Requests;

/**
 * Creation and modification requests for an APOGEE account (same form fields).
 */
class ApogeeAccountRequest extends PdfFormRequest
{
    public function rules(): array
    {
        return [
            'etbl' => 'required|string|max:255',
            'dateDM' => 'required|date',
            'nomPrenomUser' => 'required|string|max:255',
            'userName' => 'required|string|max:255',
            'fonction' => 'nullable|string|max:255',
            'tele' => 'nullable|string|max:50',
            'mac' => 'nullable|string|max:255',
            'centre_gestion' => 'nullable|array',
            'centre_traitement' => 'nullable|array',
            'centre_inscription_pedagogique' => 'nullable|array',
            'centre_incompatibilite' => 'nullable|array',
            'p1' => 'nullable',
            'p2' => 'nullable',
            'p3' => 'nullable',
            'p4' => 'nullable',
            'p5' => 'nullable',
            'p6' => 'nullable',
            'p7' => 'nullable',
            'p8' => 'nullable',
            'p9' => 'nullable|string|in:T,A',
            'composante' => 'nullable|array',
        ];
    }

    public function attributes(): array
    {
        return array_merge(parent::attributes(), [
            'nomPrenomUser' => 'Nom & Prénom',
            'userName' => "Nom d'utilisateur APOGEE",
            'fonction' => 'Fonction',
            'tele' => 'Téléphone',
            'mac' => 'Adresse MAC',
            'p9' => 'Accès responsable APOGEE',
        ]);
    }
}
