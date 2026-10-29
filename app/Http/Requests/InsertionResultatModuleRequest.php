<?php

namespace App\Http\Requests;

class InsertionResultatModuleRequest extends PdfFormRequest
{
    public function rules(): array
    {
        return [
            'etbl' => 'required|string|max:255',
            'dateDM' => 'required|date',
            'typ' => 'required|string|max:255',
            'flr' => 'required|string|max:255',
            'module' => 'required|string|max:255',
            'nrtDM' => 'required|string|max:255',
            'Semestre' => 'required|string|max:255',
            'AnneeCon' => 'required|string|max:255',
            'raso' => 'required|string',
            'ResP' => 'required|string|max:255',
            'Cordi' => 'required|string|max:255',
            'students' => 'required|array|min:1',
            'students.*.apogee' => 'required|string|max:255',
            'students.*.name' => 'required|string|max:255',
            'students.*.session' => 'required|string|max:255',
            'students.*.note_initiale' => 'required|string|max:255',
            'students.*.note_corrigee' => 'required|string|max:255',
        ];
    }

    public function attributes(): array
    {
        return array_merge(parent::attributes(), [
            'module' => 'Module',
            'ResP' => 'Responsable du module',
            'Cordi' => 'Coordinateur de la filière',
        ]);
    }
}
