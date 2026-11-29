<?php

namespace App\Filament\Widgets;

use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Composer\InstalledVersions;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Throwable;

class ReleaseInfo extends StatsOverviewWidget
{
    use HasWidgetShield;

    protected ?string $heading = 'اطلاعات نسخه در حال اجرا';

    protected static ?int $sort = -4;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        return [
            Stat::make('آخرین انتشار', $this->buildTimeLabel())
                ->description('زمان ساخت نسخه‌ی در حال اجرا داخل داکر')
                ->descriptionIcon('heroicon-m-rocket-launch')
                ->color('gray'),

            Stat::make('محیط', app()->environment())
                ->description('نسخه فیلامنت '.$this->filamentVersion())
                ->descriptionIcon('heroicon-m-server-stack')
                ->color('info'),
        ];
    }

    private function buildTimeLabel(): string
    {
        $manifest = public_path('build/manifest.json');

        if (! is_file($manifest)) {
            return 'ساخت نشده';
        }

        $buildTime = filemtime($manifest);

        if ($buildTime === false) {
            return 'نامشخص';
        }

        return jalali(date('Y-m-d H:i:s', $buildTime))->format('Y/m/d H:i');
    }

    private function filamentVersion(): string
    {
        try {
            return InstalledVersions::getPrettyVersion('filament/filament') ?? 'نامشخص';
        } catch (Throwable) {
            return 'نامشخص';
        }
    }
}
