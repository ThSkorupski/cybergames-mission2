<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Type de machine (ex. « PC gaming », « Console »). Un forfait donne accès à une catégorie.
 */
#[Fillable(['libelle', 'description'])]
class CategorieMachine extends Model
{
    protected $table = 'categories_machines';

    public function machines(): HasMany
    {
        return $this->hasMany(Machine::class, 'categorie_id');
    }

    public function forfaits(): HasMany
    {
        return $this->hasMany(Forfait::class, 'categorie_id');
    }

    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class, 'categorie_id');
    }
}
