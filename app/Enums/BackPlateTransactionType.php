<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum BackPlateTransactionType: string implements HasColor, HasIcon, HasLabel
{
    case In = 'in';
    case Out = 'out';

    public function getLabel(): string
    {
        return match ($this) {
            self::In => 'ورود',
            self::Out => 'خروج',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::In => 'success',
            self::Out => 'danger',
        };
    }

    public function getIcon(): string
    {
        return match ($this) {
            self::In => 'heroicon-o-arrow-down-tray',
            self::Out => 'heroicon-o-arrow-up-tray',
        };
    }
}
