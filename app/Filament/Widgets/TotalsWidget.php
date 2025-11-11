<?php

namespace App\Filament\Widgets;

use App\Models\Message;
use App\Models\User;
use App\Models\Work;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Works', Work::count())
            ->description('Total Works Added')
            ->descriptionIcon('heroicon-m-briefcase', IconPosition::Before)
            ->chart([1, 3, 5, 10, 25, 50])
            ->color('primary'),

            Stat::make('Total Messages', Message::count())
            ->description('Total Messages Added')
            ->descriptionIcon('heroicon-m-chat-bubble-left-ellipsis', IconPosition::Before)
            ->chart([1, 3, 5, 10, 25, 50])
            ->color('primary'),

            Stat::make('Admins', User::count())
            ->description('Total Admins')
            ->descriptionIcon('heroicon-m-user', IconPosition::Before)
            ->chart([1, 3, 5, 10, 25, 50])
            ->color('primary')
        ];
    }
}
