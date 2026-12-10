<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ForfaitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->estPersonnel();
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:100'],
            // 1440 minutes = 24 heures
            'duree_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            // 9999.99 = le maximum de la colonne decimal(6,2)
            'prix' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999.99'],
            'categorie_id' => ['required', 'integer', 'exists:categories_machines,id'],
            'actif' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'prix.decimal' => 'Le prix ne doit pas avoir plus de 2 chiffres après la virgule.',
        ];
    }
}
