<?php

namespace App\Support;

use App\Models\Shipment;
use Ariaieboy\Jalali\Jalali;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

/**
 * تجمیع تعداد (دست) ارسال‌شده روی حواله‌های خروجی برای داشبورد تولید.
 *
 * مبنا: shipments.shipped_at × shipment_items.shipped_quantity
 */
final class ShipmentQuantities
{
    /**
     * مجموع تعداد (دست) ارسال‌شده روی حواله‌های خروجی در بازه [از، تا).
     *
     * مرز «تا» انحصاری است؛ در صورت null سقفی اعمال نمی‌شود.
     */
    public static function totalShippedBetween(CarbonImmutable $from, ?CarbonImmutable $until = null): int
    {
        $query = Shipment::query()
            ->whereDate('shipments.shipped_at', '>=', $from->toDateString());

        if ($until !== null) {
            $query->whereDate('shipments.shipped_at', '<', $until->toDateString());
        }

        return (int) $query
            ->join('shipment_items', 'shipment_items.shipment_id', '=', 'shipments.id')
            ->sum('shipment_items.shipped_quantity');
    }

    /**
     * تعداد حواله‌های خروج صادره در بازه [از، تا).
     *
     * مرز «تا» انحصاری است؛ در صورت null سقفی اعمال نمی‌شود.
     */
    public static function countShipmentsBetween(CarbonImmutable $from, ?CarbonImmutable $until = null): int
    {
        $query = Shipment::query()
            ->whereDate('shipments.shipped_at', '>=', $from->toDateString());

        if ($until !== null) {
            $query->whereDate('shipments.shipped_at', '<', $until->toDateString());
        }

        return (int) $query->count();
    }

    /**
     * مجموع ارسال (دست) روی ماه‌های شمسی اخیر، از حال به عقب.
     *
     * کلیدها برچسب «نام ماه + سال شمسی» هستند (مثل «مهر ۱۴۰۵») و ترتیب از
     * قدیمی‌ترین ماه تا ماه جاری حفظ می‌شود؛ ماه‌های بدون حواله صفر می‌مانند.
     *
     * @return array<string, int>
     */
    public static function monthlyShippedMonthsBack(int $monthCount): array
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

        return self::bucketShipments(array_reverse($buckets)); // قدیمی‌ترین ← جاری
    }

    /**
     * مجموع ارسال (دست) روی ماه‌های شمسی سال مشخص؛ کلیدها نام ماه بدون سال هستند.
     *
     * ماه‌های آینده سال صفر می‌مانند، درست مثل جدول فروش ماهانه.
     *
     * @return array<string, int> فروردین تا اسفند
     */
    public static function monthlyShippedForJalaliYear(int $year): array
    {
        /** @var list<array{label: string, start: CarbonImmutable, end: CarbonImmutable}> $buckets */
        $buckets = [];

        for ($month = 1; $month <= 12; $month++) {
            $buckets[] = [
                'label' => JalaliPeriod::monthName($month),
                'start' => JalaliPeriod::monthStartFor($year, $month),
                'end' => JalaliPeriod::nextMonthStartFor($year, $month),
            ];
        }

        return self::bucketShipments($buckets);
    }

    /**
     * تجمیع ارسال حواله‌ها داخل مرزهای ماه‌های داده‌شده با یک کوئری گروه‌بندی‌شده.
     *
     * هر ردیف (یک تاریخ، یک مجموع) با مقایسه تاریخِ حواله و مرزهای انحصاری
     * ماه‌ها داخل سطلِ مربوط می‌افتد؛ تاریخ‌های بیرون از پنجره نادیده گرفته می‌شوند.
     *
     * @param  list<array{label: string, start: CarbonImmutable, end: CarbonImmutable}>  $buckets
     * @return array<string, int>
     */
    private static function bucketShipments(array $buckets): array
    {
        if ($buckets === []) {
            return [];
        }

        $from = $buckets[0]['start'];
        $until = $buckets[count($buckets) - 1]['end'];

        /** @var Collection<int, object{shipped_at: string, total_quantity: string|int}> $rows */
        $rows = Shipment::query()
            ->join('shipment_items', 'shipment_items.shipment_id', '=', 'shipments.id')
            ->whereDate('shipments.shipped_at', '>=', $from->toDateString())
            ->whereDate('shipments.shipped_at', '<', $until->toDateString())
            ->groupBy('shipments.shipped_at')
            ->selectRaw('shipments.shipped_at, sum(shipment_items.shipped_quantity) as total_quantity')
            ->get();

        $result = array_fill_keys(array_column($buckets, 'label'), 0);

        foreach ($rows as $row) {
            foreach ($buckets as $bucket) {
                if ($row->shipped_at >= $bucket['start']->toDateString()
                    && $row->shipped_at < $bucket['end']->toDateString()) {
                    $result[$bucket['label']] += (int) $row->total_quantity;

                    break;
                }
            }
        }

        return $result;
    }
}
