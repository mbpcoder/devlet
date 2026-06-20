<?php

namespace App\Filament\Pages;

use App\Channels\WebServer\IWebServer;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class WebServerControl extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Web Server';

    protected static string|\UnitEnum|null $navigationGroup = 'Infrastructure';

    protected static ?int $navigationSort = 3;

    protected string $view = 'filament.pages.web-server-control';

    public bool $isRunning = false;

    public string $currentServer = '';

    public string $statusOutput = '';

    public function mount(): void
    {
        $ws = app(IWebServer::class);
        $this->currentServer = $ws->name();
        $this->isRunning = $ws->isRunning();
        $this->statusOutput = $ws->status();
    }

    public function start(): void
    {
        $this->runAction('start');
    }

    public function stop(): void
    {
        $this->runAction('stop');
    }

    public function restart(): void
    {
        $this->runAction('restart');
    }

    public function reload(): void
    {
        $this->runAction('reload');
    }

    private function runAction(string $action): void
    {
        try {
            $ws = app(IWebServer::class);
            $ws->$action();
            $this->isRunning = $ws->isRunning();
            $this->statusOutput = $ws->status();

            Notification::make()
                ->title(ucfirst($action) . ' successful')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()
                ->title(ucfirst($action) . ' failed')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }
}
