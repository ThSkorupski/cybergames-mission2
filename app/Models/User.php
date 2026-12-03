<?php

namespace App\Models;

use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Compte de connexion : client, personnel ou admin (distingués par le rôle).
 * « role » et « actif » ne sont volontairement pas remplissables par un formulaire.
 */
#[Fillable(['nom', 'prenom', 'pseudo', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Valeurs par défaut d'un nouveau compte. */
    protected $attributes = [
        'role' => 'client',
        'actif' => true,
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'role' => Role::class,
            'actif' => 'boolean',
        ];
    }

    /** Vouchers reçus par ce client. */
    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class, 'client_id');
    }

    /** Un admin a aussi les droits du personnel. */
    public function estPersonnel(): bool
    {
        return $this->role === Role::Personnel || $this->role === Role::Admin;
    }

    public function estAdmin(): bool
    {
        return $this->role === Role::Admin;
    }

    public function nomComplet(): string
    {
        return trim($this->prenom.' '.$this->nom);
    }
}
