<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SystemStatusWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Operating System', PHP_OS_FAMILY),
            Stat::make('PHP Version', PHP_VERSION),
            Stat::make('Web Server', config('devlet.webserver', 'apache2')),
            Stat::make('WSL', isRunningInWSL() ? 'Yes' : 'No'),
        ];
    }
}
