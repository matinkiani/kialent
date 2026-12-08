<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum BackPlateProductionMethod: string implements HasLabel
{
    case Laser = 'laser';
    case Press = 'press';
    case Mix = 'mix';

    public function getLabel(): string
    {
        return match ($this) {
            self::Laser => 'لیزری',
            self::Press => 'پرسی',
            self::Mix => 'میکس',
        };
    }
}
