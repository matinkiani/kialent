<?php

namespace App\Filament\Widgets;

use App\Support\MaterialConsumption;
use Filament\Widgets\ChartWidget;

class TopConsumedMaterialsChart extends ChartWidget
{
    protected ?string $heading = 'پرمصرف‌ترین مواد';

    protected ?string $description = '۶ ماده پرمصرف در ۳۰ روز اخیر';

    protected static ?int $sort = 5;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $materials = MaterialConsumption::topMaterials(30, 6);

        return [
            'datasets' => [
                [
                    'label' => 'مصرف',
                    'data' => $materials
                        ->pluck('total')
                        ->map(fn ($total): float => (float) $total)
                        ->all(),
                    'backgroundColor' => ['#6366f1', '#8b5cf6', '#ec4899', '#f59e0b', '#10b981', '#06b6d4'],
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $materials->pluck('name')->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
