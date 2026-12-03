<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['titre', 'editeur'])]
class Jeu extends Model
{
    // sans cette ligne, Laravel chercherait une table « jeus »
    protected $table = 'jeux';

    public function machines(): BelongsToMany
    {
        return $this->belongsToMany(Machine::class, 'jeu_machine');
    }
}
