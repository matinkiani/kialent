<?php

namespace App\Filament\Widgets;

use App\Support\MaterialConsumption;
use Filament\Widgets\ChartWidget;

class DailyMaterialConsumptionChart extends ChartWidget
{
    protected ?string $heading = 'روند مصرف روزانه مواد';

    protected ?string $description = 'مجموع مقدار خروج مواد در هر روز';

    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public ?string $filter = '60';

    protected function getFilters(): ?array
    {
        return [
            '30' => '۳۰ روز اخیر',
            '60' => '۶۰ روز اخیر',
            '90' => '۹۰ روز اخیر',
        ];
    }

    protected function getData(): array
    {
        $totals = MaterialConsumption::dailyTotals((int) $this->filter);

        return [
            'datasets' => [
                [
                    'label' => 'مصرف مواد',
                    'data' => array_values($totals),
                    'borderColor' => '#6366f1',
                    'backgroundColor' => 'rgba(99, 102, 241, 0.15)',
                    'fill' => true,
                    'tension' => 0.35,
                ],
            ],
            'labels' => array_keys($totals),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
