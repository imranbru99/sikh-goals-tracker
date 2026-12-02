<?php

namespace App\Filament\DeskWidgets;

use App\Models\SevaAim;
use App\Models\CircleMember;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Aims', (string) SevaAim::query()->count())
                ->description('Sevagoal')
                ->color('primary'),
            Stat::make('Families', (string) CircleMember::query()->count())
                ->description('Sikhism')
                ->color('success'),
        ];
    }
}
