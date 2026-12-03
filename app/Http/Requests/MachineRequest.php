<?php

namespace App\Http\Requests;

use App\Enums\StatutMachine;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MachineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->estPersonnel();
    }

    public function rules(): array
    {
        return [
            'nom' => ['required', 'string', 'max:50', Rule::unique('machines', 'nom')->ignore($this->route('machine'))],
            'categorie_id' => ['required', 'integer', 'exists:categories_machines,id'],
            'statut' => ['required', Rule::enum(StatutMachine::class)],
            'jeux' => ['sometimes', 'array'],
            'jeux.*' => ['integer', 'exists:jeux,id'],
        ];
    }
}
