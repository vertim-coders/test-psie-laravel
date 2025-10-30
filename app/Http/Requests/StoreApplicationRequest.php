<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'cover_letter' => 'nullable|string|max:5000',
            'cv' => 'nullable|file|mimes:pdf|max:2048',
        ];
    }
}
