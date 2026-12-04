<?php

namespace App\Filament\Widgets;

use App\Support\MaterialConsumption;
use Filament\Widgets\ChartWidget;

class MonthlyMaterialConsumptionChart extends ChartWidget
{
    protected ?string $heading = 'روند مصرف ماهانه مواد';

    protected ?string $description = 'مجموع مصرف مواد روی ماه‌های شمسی';

    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public ?string $filter = '12';

    protected function getFilters(): ?array
    {
        return [
            '6' => '۶ ماه اخیر',
            '12' => '۱۲ ماه اخیر',
        ];
    }

    protected function getData(): array
    {
        $totals = MaterialConsumption::monthlyTotalsMonthsBack((int) $this->filter);

        return [
            'datasets' => [
                [
                    'label' => 'مصرف مواد',
                    'data' => array_values($totals),
                    'backgroundColor' => '#6366f1',
                    'borderRadius' => 6,
                ],
            ],
            'labels' => array_keys($totals),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
