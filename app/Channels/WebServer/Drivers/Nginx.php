<?php

namespace App\Channels\WebServer\Drivers;

use App\Channels\OperationSystems\OperationSystemService;
use App\Channels\WebServer\IWebServer;
use Illuminate\Support\Facades\Process;

class Nginx implements IWebServer
{
    public function __construct(
        private readonly OperationSystemService $os
    ) {}

    public function enableModules(array $modules): true
    {
        // Nginx has no module-enable concept (unlike Apache's a2enmod)
        return true;
    }

    public function start(): true
    {
        return $this->os->startService('nginx');
    }

    public function stop(): true
    {
        return $this->os->stopService('nginx');
    }

    public function restart(): true
    {
        return $this->os->restartService('nginx');
    }

    public function reload(): true
    {
        return $this->os->reloadService('nginx');
    }

    public function status(): string
    {
        $result = Process::run('nginx -t 2>&1');
        $configStatus = $result->output() ?: $result->errorOutput();
        $running = $this->isRunning() ? 'running' : 'stopped';

        return "nginx is {$running}\n{$configStatus}";
    }

    public function isRunning(): bool
    {
        return $this->os->isRunningService('nginx');
    }

    public function name(): string
    {
        return 'nginx';
    }
}
