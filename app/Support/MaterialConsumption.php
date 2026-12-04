<?php

namespace App\Support;

use App\Enums\MaterialTransactionType;
use App\Models\Material;
use App\Models\MaterialTransaction;
use App\Models\Mix;
use Ariaieboy\Jalali\Jalali;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * تجمیع مصرف مواد اولیه برای صفحه آمار انبار.
 *
 * مبنا: material_transactions با type=out (هم مصرف میکس و هم خروج دستی).
 */
final class MaterialConsumption
{
    public static function totalBetween(CarbonImmutable $from, ?CarbonImmutable $until = null): float
    {
        $query = MaterialTransaction::query()
            ->where('type', MaterialTransactionType::Out->value)
            ->whereDate('occurred_at', '>=', $from->toDateString());

        if ($until !== null) {
            $query->whereDate('occurred_at', '<', $until->toDateString());
        }

        return (float) $query->sum('quantity');
    }

    public static function totalForDays(int $days): float
    {
        [$from, $until] = self::window($days);

        return self::totalBetween($from, $until);
    }

    public static function averageDaily(int $days): float
    {
        if ($days < 1) {
            return 0.0;
        }

        return self::totalForDays($days) / $days;
    }

    /**
     * مجموع مصرف روزانه؛ کلید برچسب شمسی (مثل ۰۹/۱۵) و مقدار مجموع است.
     *
     * @return array<string, float>
     */
    public static function dailyTotals(int $days): array
    {
        [$from, $until] = self::window($days);

        $rows = MaterialTransaction::query()
            ->where('type', MaterialTransactionType::Out->value)
            ->whereDate('occurred_at', '>=', $from->toDateString())
            ->whereDate('occurred_at', '<', $until->toDateString())
            ->groupBy('occurred_at')
            ->selectRaw('occurred_at, sum(quantity) as total_quantity')
            ->toBase()
            ->get();

        $totals = [];

        foreach ($rows as $row) {
            $totals[$row->occurred_at] = (float) $row->total_quantity;
        }

        $result = [];

        for ($date = $from; $date->lt($until); $date = $date->addDay()) {
            $key = $date->format('Y-m-d');
            $result[jalali($date->toDateString())->format('m/d')] = $totals[$key] ?? 0.0;
        }

        return $result;
    }

    /**
     * مجموع مصرف روی ماه‌های شمسی اخیر، از قدیمی‌ترین به ماه جاری.
     *
     * @return array<string, float>
     */
    public static function monthlyTotalsMonthsBack(int $monthCount): array
    {
        /** @var list<array{label: string, start: CarbonImmutable, end: CarbonImmutable}> $buckets */
        $buckets = [];

        $now = Jalali::now();
        $year = $now->getYear();
        $month = $now->getMonth();

        for ($i = 0; $i < $monthCount; $i++) {
            $buckets[] = [
                'label' => JalaliPeriod::monthName($month).' '.$year,
                'start' => JalaliPeriod::monthStartFor($year, $month),
                'end' => JalaliPeriod::nextMonthStartFor($year, $month),
            ];

            $month--;

            if ($month === 0) {
                $month = 12;
                $year--;
            }
        }

        $buckets = array_reverse($buckets);

        if ($buckets === []) {
            return [];
        }

        $rows = MaterialTransaction::query()
            ->where('type', MaterialTransactionType::Out->value)
            ->whereDate('occurred_at', '>=', $buckets[0]['start']->toDateString())
            ->whereDate('occurred_at', '<', $buckets[count($buckets) - 1]['end']->toDateString())
            ->groupBy('occurred_at')
            ->selectRaw('occurred_at, sum(quantity) as total_quantity')
            ->toBase()
            ->get();

        $result = array_fill_keys(array_column($buckets, 'label'), 0.0);

        foreach ($rows as $row) {
            $date = $row->occurred_at;

            foreach ($buckets as $bucket) {
                if ($date >= $bucket['start']->toDateString() && $date < $bucket['end']->toDateString()) {
                    $result[$bucket['label']] += (float) $row->total_quantity;

                    break;
                }
            }
        }

        return $result;
    }

    /**
     * پرمصرف‌ترین مواد در بازه اخیر.
     *
     * @return Collection<int, \stdClass>
     */
    public static function topMaterials(int $days, int $limit = 6): Collection
    {
        [$from, $until] = self::window($days);

        return MaterialTransaction::query()
            ->join('materials', 'materials.id', '=', 'material_transactions.material_id')
            ->where('material_transactions.type', MaterialTransactionType::Out->value)
            ->whereDate('material_transactions.occurred_at', '>=', $from->toDateString())
            ->whereDate('material_transactions.occurred_at', '<', $until->toDateString())
            ->groupBy('materials.id', 'materials.name')
            ->selectRaw('materials.id as material_id, materials.name as name, sum(material_transactions.quantity) as total')
            ->orderByDesc('total')
            ->limit($limit)
            ->toBase()
            ->get();
    }

    public static function mixCountBetween(CarbonImmutable $from, ?CarbonImmutable $until = null): int
    {
        $query = Mix::query()->whereDate('mixed_at', '>=', $from->toDateString());

        if ($until !== null) {
            $query->whereDate('mixed_at', '<', $until->toDateString());
        }

        return (int) $query->count();
    }

    public static function mixCountForDays(int $days): int
    {
        [$from, $until] = self::window($days);

        return self::mixCountBetween($from, $until);
    }

    public static function negativeStockCount(): int
    {
        return Material::query()
            ->whereRaw(
                '(select coalesce(sum(case when type = ? then quantity else -quantity end), 0) from material_transactions where material_transactions.material_id = materials.id) < 0',
                [MaterialTransactionType::In->value],
            )
            ->count();
    }

    /**
     * بازه N روزه شامل امروز؛ مرز پایان انحصاری است.
     *
     * @return array{0: CarbonImmutable, 1: CarbonImmutable}
     */
    private static function window(int $days): array
    {
        $days = max($days, 1);
        $until = CarbonImmutable::now()->addDay()->startOfDay();
        $from = $until->subDays($days);

        return [$from, $until];
    }
}
