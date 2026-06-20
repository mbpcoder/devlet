<?php

namespace App\Channels\OperationSystems\Drivers;

use App\Channels\OperationSystems\IOperationSystem;
use Illuminate\Support\Facades\Process;

class Mac implements IOperationSystem
{
    private array $serviceMap = [
        'apache2' => 'httpd',
        'nginx'   => 'nginx',
        'mysql'   => 'mysql',
        'redis'   => 'redis',
    ];

    private function brewName(string $name): string
    {
        return $this->serviceMap[$name] ?? $name;
    }

    public function install(array $applications): bool
    {
        if (empty($applications)) {
            return true;
        }

        $packages = implode(' ', array_map('escapeshellarg', $applications));
        $result = Process::run("brew install $packages");

        if ($result->failed()) {
            $result->throw();
        }

        return true;
    }

    public function startService(string $name): true
    {
        return $this->runBrewService('start', $name);
    }

    public function stopService(string $name): true
    {
        return $this->runBrewService('stop', $name);
    }

    public function restartService(string $name): true
    {
        return $this->runBrewService('restart', $name);
    }

    public function reloadService(string $name): true
    {
        // Homebrew services have no reload concept — restart instead
        return $this->restartService($name);
    }

    public function isRunningService(string $name): bool
    {
        $result = Process::run('brew services list');
        $brewName = $this->brewName($name);

        foreach (explode("\n", $result->output()) as $line) {
            if (str_contains($line, $brewName) && str_contains(strtolower($line), 'started')) {
                return true;
            }
        }

        return false;
    }

    private function runBrewService(string $action, string $name): true
    {
        $result = Process::run("brew services {$action} {$this->brewName($name)}");

        if ($result->failed()) {
            $result->throw();
        }

        return true;
    }
}
