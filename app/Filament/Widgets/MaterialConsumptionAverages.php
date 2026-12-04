<?php

namespace App\Filament\Widgets;

use App\Support\MaterialConsumption;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MaterialConsumptionAverages extends StatsOverviewWidget
{
    protected ?string $heading = 'میانگین مصرف روزانه مواد';

    protected ?string $description = 'مجموع مقادیر خروج مواد در بازه‌های اخیر';

    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        return [
            $this->averageStat(7, '۷ روز'),
            $this->averageStat(14, '۱۴ روز'),
            $this->averageStat(30, '۳۰ روز'),
            $this->averageStat(60, '۶۰ روز'),
        ];
    }

    private function averageStat(int $days, string $label): Stat
    {
        $average = MaterialConsumption::averageDaily($days);
        $total = MaterialConsumption::totalForDays($days);

        return Stat::make("میانگین مصرف {$label}", number_format($average, 2))
            ->description('مجموع '.number_format($total, 2).' در '.$label)
            ->descriptionIcon('heroicon-m-chart-bar')
            ->color($average > 0 ? 'info' : 'gray');
    }
}
