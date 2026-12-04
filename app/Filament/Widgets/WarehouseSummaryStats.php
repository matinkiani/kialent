<?php

namespace App\Filament\Widgets;

use App\Models\Material;
use App\Support\MaterialConsumption;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class WarehouseSummaryStats extends StatsOverviewWidget
{
    protected ?string $heading = 'خلاصه وضعیت انبار';

    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $activeMaterials = Material::query()->where('is_active', true)->count();
        $totalMaterials = Material::query()->count();
        $mixCount30 = MaterialConsumption::mixCountForDays(30);
        $consumption30 = MaterialConsumption::totalForDays(30);
        $negativeStock = MaterialConsumption::negativeStockCount();

        return [
            Stat::make('مواد فعال', number_format($activeMaterials))
                ->description('از مجموع '.number_format($totalMaterials).' ماده ثبت‌شده')
                ->descriptionIcon('heroicon-m-beaker')
                ->color('info'),

            Stat::make('میکس ۳۰ روز اخیر', number_format($mixCount30))
                ->description('تعداد میکس‌های ثبت‌شده')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success'),

            Stat::make('مصرف ۳۰ روز اخیر', number_format($consumption30, 2))
                ->description('مجموع مقادیر خروج مواد')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('warning'),

            Stat::make('مواد با موجودی منفی', number_format($negativeStock))
                ->description($negativeStock > 0 ? 'نیاز به بررسی موجودی' : 'همه موجودی‌ها سالم است')
                ->descriptionIcon($negativeStock > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                ->color($negativeStock > 0 ? 'danger' : 'success'),
        ];
    }
}
