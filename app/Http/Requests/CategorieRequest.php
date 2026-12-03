<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategorieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->estPersonnel();
    }

    public function rules(): array
    {
        return [
            'libelle' => ['required', 'string', 'max:100', Rule::unique('categories_machines', 'libelle')->ignore($this->route('categorie'))],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
