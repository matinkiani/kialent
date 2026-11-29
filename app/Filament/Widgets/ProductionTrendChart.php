<?php

namespace App\Filament\Widgets;

use App\Support\JalaliPeriod;
use App\Support\ShipmentQuantities;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\ChartWidget;

class ProductionTrendChart extends ChartWidget
{
    use HasWidgetShield;

    protected ?string $heading = 'روند ماهانه تولید';

    protected ?string $description = 'مجموع تعداد (دست) ارسال‌شده روی حواله‌های خروجی';

    protected static ?int $sort = 6;

    protected static bool $isLazy = false;

    public ?string $filter = '6';

    protected function getFilters(): ?array
    {
        return [
            '6' => '۶ ماه اخیر',
            '9' => '۹ ماه اخیر',
            '12' => '۱۲ ماه اخیر',
            'year' => 'سال شمسی جاری',
        ];
    }

    protected function getData(): array
    {
        if ($this->filter === 'year') {
            $totals = ShipmentQuantities::monthlyShippedForJalaliYear(JalaliPeriod::currentYearNumber());
            $labels = JalaliPeriod::monthNamesOfYear();
        } else {
            $totals = ShipmentQuantities::monthlyShippedMonthsBack((int) $this->filter);
            $labels = array_keys($totals);
        }

        $values = array_values($totals);

        return [
            'datasets' => [
                [
                    'label' => 'تولید (دست)',
                    'data' => $values,
                    'backgroundColor' => $this->barColors($values),
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    /**
     * رنگ هر ستون بر اساس بزرگی مقدار؛ از روشن (کم) به تیره (زیاد).
     *
     * @param  array<int, int>  $values
     * @return array<int, string>
     */
    private function barColors(array $values): array
    {
        $max = max($values);

        if ($max === 0) {
            return array_fill(0, count($values), '#c7d2fe');
        }

        return array_map(fn (int $value): string => sprintf(
            'hsl(243, 75%%, %d%%)',
            82 - (int) floor(($value / $max) * 40),
        ), $values);
    }
}
