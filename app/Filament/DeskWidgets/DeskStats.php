<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProjectMile;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Milestones', (string) ProjectMile::query()->count())
                ->description('Milepost records')
                ->color('primary'),
        ];
    }
}
