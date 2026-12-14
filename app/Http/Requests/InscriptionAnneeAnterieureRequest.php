<?php

namespace App\Http\Requests;

class InscriptionAnneeAnterieureRequest extends PdfFormRequest
{
    public function rules(): array
    {
        return [
            'etbl' => 'required|string|max:255',
            'dateDM' => 'required|date',
            'typ' => 'required|string|max:255',
            'flr' => 'required|string|max:255',
            'nrtDM' => 'required|string|max:255',
            'aneINS' => 'required|string|max:255',
            'mtf' => 'required|string',
            'students' => 'required|array|min:1',
            'students.*.apogee' => 'required|string|max:255',
            'students.*.name' => 'required|string|max:255',
        ];
    }
}
