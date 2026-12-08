<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum BackPlateThickness: string implements HasLabel
{
    case Four = '4';
    case FourPointFive = '4.5';
    case Five = '5';
    case Six = '6';

    public function getLabel(): string
    {
        return match ($this) {
            self::Four => '۴ میل',
            self::FourPointFive => '۴.۵ میل',
            self::Five => '۵ میل',
            self::Six => '۶ میل',
        };
    }
}
