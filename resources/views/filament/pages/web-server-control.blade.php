<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament::section>
            <div class="flex items-center gap-4">
                <div class="flex-1">
                    <p class="text-lg font-semibold text-gray-900 dark:text-white capitalize">
                        {{ $currentServer }}
                    </p>
                    <div class="flex items-center gap-2 mt-1">
                        @if($isRunning)
                            <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-full text-xs font-medium bg-success-100 text-success-700 dark:bg-success-900 dark:text-success-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-success-500 animate-pulse"></span>
                                Running
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded-full text-xs font-medium bg-danger-100 text-danger-700 dark:bg-danger-900 dark:text-danger-300">
                                <span class="w-1.5 h-1.5 rounded-full bg-danger-500"></span>
                                Stopped
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </x-filament::section>

        <x-filament::section heading="Controls">
            <div class="flex flex-wrap gap-3">
                <x-filament::button wire:click="start" color="success" icon="heroicon-m-play">
                    Start
                </x-filament::button>

                <x-filament::button wire:click="stop" color="danger" icon="heroicon-m-stop">
                    Stop
                </x-filament::button>

                <x-filament::button wire:click="restart" color="warning" icon="heroicon-m-arrow-path">
                    Restart
                </x-filament::button>

                <x-filament::button wire:click="reload" color="info" icon="heroicon-m-arrow-path-rounded-square">
                    Reload
                </x-filament::button>
            </div>
        </x-filament::section>

        @if($statusOutput)
            <x-filament::section heading="Status">
                <pre class="text-xs font-mono bg-gray-900 text-green-400 p-4 rounded-lg overflow-auto max-h-64 whitespace-pre-wrap">{{ $statusOutput }}</pre>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
