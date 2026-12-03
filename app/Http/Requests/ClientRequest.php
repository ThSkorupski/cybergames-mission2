<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Règles du formulaire client (création et modification). */
class ClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        // compte visé en modification (null à la création)
        $client = $this->route('client');
        abort_if($client?->estPersonnel(), 404);

        return (bool) $this->user()?->estPersonnel();
    }

    public function rules(): array
    {
        $client = $this->route('client');

        return [
            'nom' => ['required', 'string', 'max:100'],
            'prenom' => ['required', 'string', 'max:100'],
            'pseudo' => ['nullable', 'string', 'min:3', 'max:50', Rule::unique('users', 'pseudo')->ignore($client)],
            'email' => ['required', 'string', 'email', 'max:180', Rule::unique('users', 'email')->ignore($client)],
            // obligatoire à la création seulement ; 72 = limite de l'algorithme de hachage
            'password' => [$client ? 'nullable' : 'required', 'string', 'min:8', 'max:72'],
            'actif' => ['sometimes', 'boolean'],
        ];
    }
}
