<?php

namespace App\Http\Requests;

class CalculNotesRequest extends PdfFormRequest
{
    public function rules(): array
    {
        return [
            'etbl' => 'required|string|max:255',
            'dateDM' => 'required|date',
            'NomPrenomETD' => 'required|string|max:255',
            'NumETD' => 'required|string|max:255',
            'cycle' => 'required|string|max:255',
            'filiere' => 'required|string|max:255',
            'AnneeCon' => 'required|string|max:255',
            'semesters' => 'required|array|min:1',
            'semesters.*' => 'required|string|max:255',
            // The edit form does not resend the reason; the stored one is kept.
            'mtf' => $this->isMethod('post') ? 'required|string' : 'nullable|string',
        ];
    }

    public function attributes(): array
    {
        return array_merge(parent::attributes(), [
            'NomPrenomETD' => 'Nom & Prénom',
            'NumETD' => "Numéro d'Apogée",
            'cycle' => 'Cycle',
            'filiere' => 'Filière',
            'semesters' => 'Semestres',
        ]);
    }
}
