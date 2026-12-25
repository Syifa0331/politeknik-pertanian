<?php

namespace App\Enums;

enum ProductAvailability: string
{
    case Tersedia = 'tersedia';
    case Habis = 'habis';

    public function label(): string
    {
        return match ($this) {
            self::Tersedia => 'Tersedia',
            self::Habis => 'Habis',
        };
    }
}
