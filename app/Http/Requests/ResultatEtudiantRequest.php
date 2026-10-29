<?php

namespace App\Http\Requests;

class ResultatEtudiantRequest extends PdfFormRequest
{
    public function rules(): array
    {
        return [
            'etbl' => 'required|string|max:255',
            'dateDM' => 'required|date',
            'NomPrenom' => 'required|string|max:10000',
            'NumApogee' => 'required|string|max:10000',
            'typ' => 'required|string|max:255',
            'flr' => 'required|string|max:255',
            'Semestre' => 'required|string|max:255',
            'AnneeCon' => 'required|string|max:255',
            'nrtDM' => 'required|string|max:255',
            'raison' => 'required|string',
            'modules' => 'required|array|min:1',
            'modules.*.M' => 'required|string|max:255',
            'modules.*.S' => 'required|string|max:255',
            'modules.*.NI' => 'required|string|max:255',
            'modules.*.NC' => 'required|string|max:255',
        ];
    }
}
