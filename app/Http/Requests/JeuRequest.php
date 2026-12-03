<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JeuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->estPersonnel();
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:150', Rule::unique('jeux', 'titre')->ignore($this->route('jeu'))],
            'editeur' => ['nullable', 'string', 'max:100'],
        ];
    }
}
