<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum BackPlatePadType: string implements HasLabel
{
    case Simple = 'simple';
    case Notched = 'notched';
    case Right = 'right';
    case Left = 'left';

    public function getLabel(): string
    {
        return match ($this) {
            self::Simple => 'ساده',
            self::Notched => 'نک‌دار',
            self::Right => 'راست',
            self::Left => 'چپ',
        };
    }
}
