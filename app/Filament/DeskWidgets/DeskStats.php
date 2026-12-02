<?php

namespace App\Filament\DeskWidgets;

use App\Models\BillDue;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Bills', (string) BillDue::query()->count())
                ->description('Billtap records')
                ->color('primary'),
        ];
    }
}
