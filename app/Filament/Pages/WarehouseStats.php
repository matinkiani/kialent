<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DailyMaterialConsumptionChart;
use App\Filament\Widgets\MaterialConsumptionAverages;
use App\Filament\Widgets\MaterialStockOverviewTable;
use App\Filament\Widgets\MonthlyMaterialConsumptionChart;
use App\Filament\Widgets\TopConsumedMaterialsChart;
use App\Filament\Widgets\WarehouseSummaryStats;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class WarehouseStats extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'انبار';

    protected static ?int $navigationSort = 5;

    /**
     * @param  array<string, mixed>  $parameters
     */
    public static function canAccess(array $parameters = []): bool
    {
        return (bool) auth()->user()?->can('View:WarehouseStats');
    }

    public static function getNavigationLabel(): string
    {
        return 'آمار انبار';
    }

    public function getTitle(): string
    {
        return 'آمار انبار و مصرف مواد';
    }

    protected function getHeaderWidgets(): array
    {
        return [
            MaterialConsumptionAverages::class,
            WarehouseSummaryStats::class,
            DailyMaterialConsumptionChart::class,
            MonthlyMaterialConsumptionChart::class,
            TopConsumedMaterialsChart::class,
            MaterialStockOverviewTable::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int|array
    {
        return 2;
    }
}
