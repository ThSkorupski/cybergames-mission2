<?php

namespace App\Http\Requests;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Formulaire d'attribution de vouchers. */
class AttributionRequest extends FormRequest
{
    public const QUANTITE_MAX = 10;

    public function authorize(): bool
    {
        return (bool) $this->user()?->estPersonnel();
    }

    public function rules(): array
    {
        return [
            // vérifié côté serveur : la liste déroulante peut être falsifiée
            'client_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', Role::Client->value)->where('actif', 1)],
            'forfait_id' => ['required', 'integer', Rule::exists('forfaits', 'id')->where('actif', 1)],
            'quantite' => ['required', 'integer', 'min:1', 'max:'.self::QUANTITE_MAX],
        ];
    }

    public function messages(): array
    {
        return [
            'client_id.exists' => 'Choisissez un client avec un compte actif.',
            'forfait_id.exists' => 'Choisissez un forfait actif.',
        ];
    }
}
