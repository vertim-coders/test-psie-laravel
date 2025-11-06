<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        //The user must be authenticated (middleware auth:sanctum)
        return true;
    }

    public function rules(): array
    {
        return [
            'cover_letter' => 'nullable|string|min:10|max:5000',
            'cv' => ['required', 'file', 'mimes:pdf', 'max:2048'], // 2 Mo,
        ];
    }
     // Custom error messages
        public function messages(): array
    {
        return [
            'cv.required' => 'Le CV au format PDF est requis.',
            'cv.mimes' => 'Le CV doit être un fichier PDF.',
            'cv.max' => 'Le CV ne doit pas dépasser 2 Mo.',
            'cover_letter.min' => 'La lettre de motivation doit contenir au moins 10 caractères.',
        ];
    }
}
