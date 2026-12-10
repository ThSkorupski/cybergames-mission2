<?php

namespace App\Models;

use App\Enums\StatutMachine;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['nom', 'categorie_id', 'statut'])]
class Machine extends Model
{
    protected $attributes = [
        'statut' => 'disponible',
    ];

    protected function casts(): array
    {
        return ['statut' => StatutMachine::class];
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(CategorieMachine::class, 'categorie_id');
    }

    public function jeux(): BelongsToMany
    {
        return $this->belongsToMany(Jeu::class, 'jeu_machine');
    }

    /** Le voucher qui occupe la machine en ce moment, s'il y en a un. */
    public function voucherEnCours(): HasOne
    {
        return $this->hasOne(Voucher::class)->enCours();
    }

    /** Filtre « libre » : disponible et sans voucher en cours. */
    public function scopeLibre(Builder $requete): void
    {
        $requete->where('statut', StatutMachine::Disponible)->whereDoesntHave('voucherEnCours');
    }

    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class);
    }
}
