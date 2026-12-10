<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nom', 'duree_minutes', 'prix', 'categorie_id', 'actif'])]
class Forfait extends Model
{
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

    /** Durée affichée à l'écran, ex. « 45 min », « 2 h », « 1 h 30 ». */
    public function dureeLisible(): string
    {
        $heures = intdiv($this->duree_minutes, 60);
        $minutes = $this->duree_minutes % 60;

        if ($heures === 0) {
            return $minutes.' min';
        }

        return $minutes === 0 ? $heures.' h' : sprintf('%d h %02d', $heures, $minutes);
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
