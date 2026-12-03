<?php

namespace App\Enums;

enum Role: string
{
    case Client = 'client';
    case Personnel = 'personnel';
    case Admin = 'admin';

    public function libelle(): string
    {
        return match ($this) {
            self::Client => 'Client',
            self::Personnel => 'Personnel',
            self::Admin => 'Administrateur',
        };
    }
}
