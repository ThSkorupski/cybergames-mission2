<?php

namespace App\Models\Concerns;

/** Pour les modèles qui ont une colonne « duree_minutes ». */
trait DureeLisible
{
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
}
