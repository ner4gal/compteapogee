<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Base request for the forms that generate a PDF.
 *
 * Messages are in French regardless of the application locale, and the
 * preview modal receives them as a 422 JSON response (it sends Accept: application/json).
 */
abstract class PdfFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function messages(): array
    {
        return [
            'required' => 'Le champ « :attribute » est obligatoire.',
            'string' => 'Le champ « :attribute » doit être un texte.',
            'max' => 'Le champ « :attribute » ne doit pas dépasser :max caractères.',
            'date' => 'Le champ « :attribute » doit être une date valide.',
            'email' => 'Le champ « :attribute » doit être une adresse e-mail valide.',
            'array' => 'Le champ « :attribute » est invalide.',
            'min' => 'Le champ « :attribute » doit contenir au moins :min élément(s).',
            'in' => 'La valeur du champ « :attribute » est invalide.',
        ];
    }
}
