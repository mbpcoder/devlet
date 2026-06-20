<?php

namespace App\Filament\Pages;

use App\Channels\OperationSystems\OperationSystemService;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class PackageInstaller extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationLabel = 'Package Installer';

    protected static string|\UnitEnum|null $navigationGroup = 'Infrastructure';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.package-installer';

    public array $selectedPackages = [];

    public string $output = '';

    public bool $installing = false;

    public function getPhpVersionOptions(): array
    {
        $versions = config('devlet.packages.php_versions', []);
        $os = strtolower(PHP_OS_FAMILY);

        return collect($versions)->mapWithKeys(function ($v) use ($os) {
            $pkg = $os === 'linux' ? "php{$v}-fpm" : "php@{$v}";
            return [$pkg => "PHP {$v}"];
        })->toArray();
    }

    public function getOsPackageOptions(): array
    {
        $os = strtolower(PHP_OS_FAMILY);
        $packages = config("devlet.packages.{$os}", []);

        $options = [];

        foreach ($packages as $category => $pkgs) {
            foreach ($pkgs as $pkg) {
                $options[$pkg] = ucfirst($category) . ': ' . $pkg;
            }
        }

        return $options;
    }

    public function install(): void
    {
        if (empty($this->selectedPackages)) {
            Notification::make()
                ->title('No packages selected')
                ->warning()
                ->send();
            return;
        }

        $this->installing = true;
        $this->output = '';

        try {
            $os = app(OperationSystemService::class);
            $os->install($this->selectedPackages);

            $this->output = 'Installation completed successfully.';

            Notification::make()
                ->title('Packages installed successfully')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            $this->output = $e->getMessage();

            Notification::make()
                ->title('Installation failed')
                ->body($e->getMessage())
                ->danger()
                ->send();
        } finally {
            $this->installing = false;
        }
    }
}
