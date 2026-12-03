<?php

namespace App\Models;

use App\Enums\StatutMachine;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class);
    }
}
