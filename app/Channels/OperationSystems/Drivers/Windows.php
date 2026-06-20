<?php

namespace App\Channels\OperationSystems\Drivers;

use App\Channels\OperationSystems\IOperationSystem;
use Illuminate\Support\Facades\Process;

class Windows implements IOperationSystem
{
    public function install(array $applications): bool
    {
        if (empty($applications)) {
            return true;
        }

        foreach ($applications as $app) {
            $result = Process::run("winget install --id " . escapeshellarg($app) . " -e --silent --accept-package-agreements --accept-source-agreements");

            if ($result->failed()) {
                $result->throw();
            }
        }

        return true;
    }

    public function startService(string $name): true
    {
        $result = Process::run("sc start {$name}");

        if ($result->failed()) {
            $result->throw();
        }

        return true;
    }

    public function stopService(string $name): true
    {
        $result = Process::run("sc stop {$name}");

        if ($result->failed()) {
            $result->throw();
        }

        return true;
    }

    public function restartService(string $name): true
    {
        $this->stopService($name);
        return $this->startService($name);
    }

    public function reloadService(string $name): true
    {
        // Windows services have no reload concept — restart instead
        return $this->restartService($name);
    }

    public function isRunningService(string $name): bool
    {
        $result = Process::run("sc query {$name}");
        return str_contains(strtoupper($result->output()), 'RUNNING');
    }
}
