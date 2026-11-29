<?php

namespace App\Filament\Widgets;

use App\Support\JalaliPeriod;
use App\Support\ShipmentQuantities;
use Ariaieboy\Jalali\Jalali;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductionStatsOverview extends StatsOverviewWidget
{
    use HasWidgetShield;

    protected ?string $heading = 'آمار تولید کارخانه (بر پایه حواله خروج)';

    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $yearStart = JalaliPeriod::yearStart();
        $previousMonthStart = JalaliPeriod::previousMonthStart();
        $monthStart = JalaliPeriod::monthStart();

        $shippedThisMonth = ShipmentQuantities::totalShippedBetween($monthStart);
        $shippedLastMonth = ShipmentQuantities::totalShippedBetween($previousMonthStart, $monthStart);
        $shippedThisYear = ShipmentQuantities::totalShippedBetween($yearStart);

        $monthlyTotals = ShipmentQuantities::monthlyShippedForJalaliYear(JalaliPeriod::currentYearNumber());
        $bestTotal = max($monthlyTotals);
        $bestMonthName = (string) array_search($bestTotal, $monthlyTotals, true);

        return [
            $this->monthStat('تولید این ماه (دست)', $shippedThisMonth, $shippedLastMonth),

            Stat::make('تولید ماه قبل (دست)', number_format($shippedLastMonth))
                ->description('ماه شمسی '.JalaliPeriod::monthName($this->previousMonthNumber()))
                // ->descriptionIcon('heroicon-m-calendar-minus')
                ->color('info'),

            Stat::make('تولید امسال (دست)', number_format($shippedThisYear))
                ->description('از ابتدای سال شمسی '.number_format(JalaliPeriod::currentYearNumber()))
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),

            Stat::make('رکورد ماهانه', number_format($bestTotal).' دست')
                ->description($bestTotal > 0
                    ? 'بیشترین تولید ماهانه: '.$bestMonthName
                    : 'تاریخچه تولید سال جاری خالی است')
                ->descriptionIcon('heroicon-m-trophy')
                ->color($bestTotal > 0 ? 'warning' : 'gray'),

            Stat::make('حواله‌های خروج این ماه', number_format(ShipmentQuantities::countShipmentsBetween($monthStart)))
                ->description('صادره از ابتدای ماه شمسی')
                ->descriptionIcon('heroicon-m-truck')
                ->color('info'),
        ];
    }

    /**
     * مقایسه درصدی تولید ماه جاری با ماه قبل؛ ناقص بودن ماه جاری طبیعی است.
     */
    private function monthStat(string $label, int $current, int $previous): Stat
    {
        $stat = Stat::make($label, number_format($current))
            ->description('ماه شمسی '.JalaliPeriod::monthName(JalaliPeriod::currentMonthNumber()));

        if ($previous === 0) {
            return $stat->descriptionIcon('heroicon-m-minus')
                ->color($current > 0 ? 'success' : 'gray');
        }

        $changePercent = (int) round((($current - $previous) / $previous) * 100);

        if ($changePercent === 0) {
            return $stat->description('بدون تغییر نسبت به ماه قبل ('.number_format($previous).')')
                ->descriptionIcon('heroicon-m-minus')
                ->color('gray');
        }

        return $stat
            ->description(($changePercent > 0 ? '+' : '').number_format($changePercent).'% نسبت به ماه قبل ('.number_format($previous).')')
            ->descriptionIcon($changePercent > 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
            ->color($changePercent > 0 ? 'success' : 'danger');
    }

    private function previousMonthNumber(): int
    {
        $previous = Jalali::now()->getMonth() - 1;

        return $previous === 0 ? 12 : $previous;
    }
}
