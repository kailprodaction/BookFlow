<?php

namespace App\Enums;

enum Role: string
{
    case Client = 'client';
    case Specialist = 'specialist';
    case Admin = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::Client => 'Client',
            self::Specialist => 'Specialist',
            self::Admin => 'Administrator',
        };
    }
}
