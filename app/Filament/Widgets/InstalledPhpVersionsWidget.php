<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Process;

class InstalledPhpVersionsWidget extends Widget
{
    protected static string $view = 'filament.widgets.installed-php-versions';

    protected int | string | array $columnSpan = 'full';

    public function getInstalledVersions(): array
    {
        try {
            return match (PHP_OS_FAMILY) {
                'Darwin'  => $this->detectMac(),
                'Windows' => $this->detectWindows(),
                default   => $this->detectLinux(),
            };
        } catch (\Throwable) {
            return [];
        }
    }

    private function detectLinux(): array
    {
        $result = Process::run('update-alternatives --list php 2>/dev/null');
        $versions = [];

        foreach (explode("\n", trim($result->output())) as $line) {
            if (preg_match('/php(\d+\.\d+)/', $line, $m)) {
                $versions[] = $m[1];
            }
        }

        if (empty($versions)) {
            $result = Process::run('ls /usr/bin/php* 2>/dev/null');
            foreach (explode("\n", trim($result->output())) as $line) {
                if (preg_match('/php(\d+\.\d+)$/', $line, $m)) {
                    $versions[] = $m[1];
                }
            }
        }

        return array_unique($versions);
    }

    private function detectMac(): array
    {
        $result = Process::run('brew list --formula 2>/dev/null | grep "^php"');
        $versions = [];

        foreach (explode("\n", trim($result->output())) as $line) {
            if (preg_match('/php@?(\d+\.\d+)/', $line, $m)) {
                $versions[] = $m[1];
            } elseif (trim($line) === 'php') {
                $v = Process::run('php -r "echo PHP_MAJOR_VERSION.\".\".PHP_MINOR_VERSION;"');
                $versions[] = trim($v->output());
            }
        }

        return array_unique($versions);
    }

    private function detectWindows(): array
    {
        $result = Process::run('where php 2>nul');
        $versions = [];

        foreach (explode("\n", trim($result->output())) as $line) {
            if (preg_match('/php(\d+\.\d+)/i', $line, $m)) {
                $versions[] = $m[1];
            }
        }

        return array_unique($versions);
    }
}
