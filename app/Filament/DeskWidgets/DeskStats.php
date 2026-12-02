<?php

namespace App\Filament\DeskWidgets;

use App\Models\StudyBlock;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Study', (string) StudyBlock::query()->count())
                ->description('Studyblock records')
                ->color('primary'),
        ];
    }
}
