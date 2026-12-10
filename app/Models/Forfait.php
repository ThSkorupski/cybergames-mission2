<?php

namespace App\Models;

use App\Models\Concerns\DureeLisible;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nom', 'duree_minutes', 'prix', 'categorie_id', 'actif'])]
class Forfait extends Model
{
    use DureeLisible;

    protected $attributes = [
        'actif' => true,
    ];

    protected function casts(): array
    {
        return [
            'duree_minutes' => 'integer',
            // decimal : évite les erreurs d'arrondi sur les prix
            'prix' => 'decimal:2',
            'actif' => 'boolean',
        ];
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(CategorieMachine::class, 'categorie_id');
    }

    public function vouchers(): HasMany
    {
        return $this->hasMany(Voucher::class);
    }
}
