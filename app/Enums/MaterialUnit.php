<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum MaterialUnit: string implements HasLabel
{
    case Kilogram = 'kg';
    case Liter = 'liter';
    case Piece = 'piece';

    public function getLabel(): string
    {
        return match ($this) {
            self::Kilogram => 'کیلوگرم',
            self::Liter => 'لیتر',
            self::Piece => 'عدد',
        };
    }
}
