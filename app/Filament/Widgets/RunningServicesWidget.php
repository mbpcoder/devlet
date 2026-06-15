<?php

namespace App\Filament\Widgets;

use App\Channels\OperationSystems\IOperationSystem;
use Filament\Widgets\Widget;

class RunningServicesWidget extends Widget
{
    protected static string $view = 'filament.widgets.running-services';

    protected static ?string $pollingInterval = '10s';

    protected int | string | array $columnSpan = 'full';

    public function getServices(): array
    {
        $os = app(IOperationSystem::class);

        $services = ['apache2', 'nginx', 'mysql', 'redis'];

        return collect($services)->map(fn ($service) => [
            'name'    => $service,
            'running' => $this->safeCheck($os, $service),
        ])->toArray();
    }

    private function safeCheck(IOperationSystem $os, string $service): bool
    {
        try {
            return $os->isRunningService($service);
        } catch (\Throwable) {
            return false;
        }
    }
}
