<?php

namespace App\Filament\DeskWidgets;

use App\Models\PerfMetric;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Metrics', (string) PerfMetric::query()->count())
                ->description('Metricboard records')
                ->color('primary'),
        ];
    }
}
