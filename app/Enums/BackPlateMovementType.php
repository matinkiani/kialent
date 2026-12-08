<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum BackPlateMovementType: string implements HasColor, HasLabel
{
    case Purchase = 'purchase';
    case OrderOut = 'order_out';
    case ScrapIn = 'scrap_in';
    case ReturnIn = 'production_return';
    case SmallOut = 'small_out';
    case Adjustment = 'adjustment';

    public function getLabel(): string
    {
        return match ($this) {
            self::Purchase => 'ورود عمده',
            self::OrderOut => 'خروج سفارش',
            self::ScrapIn => 'ورود ضایعات',
            self::ReturnIn => 'ورود برگشتی',
            self::SmallOut => 'خروج خرد',
            self::Adjustment => 'اصلاح انبار',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Purchase => 'success',
            self::OrderOut => 'danger',
            self::ScrapIn => 'warning',
            self::ReturnIn => 'info',
            self::SmallOut => 'gray',
            self::Adjustment => 'primary',
        };
    }

    public function direction(): ?BackPlateTransactionType
    {
        return match ($this) {
            self::Purchase, self::ScrapIn, self::ReturnIn => BackPlateTransactionType::In,
            self::OrderOut, self::SmallOut => BackPlateTransactionType::Out,
            self::Adjustment => null,
        };
    }

    public function requiresOrder(): bool
    {
        return $this === self::OrderOut;
    }
}
