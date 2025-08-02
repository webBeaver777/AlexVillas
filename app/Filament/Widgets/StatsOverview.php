<?php

namespace App\Filament\Widgets;

use App\Models\Complex;
use App\Models\Construction;
use App\Models\Post;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    use HasWidgetShield;

    protected function getHeading(): string
    {
        return 'Статистика';
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Количество комплексов', Complex::count())
                ->description('7% up')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
//                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),
            Stat::make('Количество апартаментов', Construction::count())
                ->description('7% up')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
//                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),
            Stat::make('Количество постов', Post::count())
                ->description('7% up')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
//                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('success'),
        ];
    }
}
