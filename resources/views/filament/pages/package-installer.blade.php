<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament::section heading="PHP Versions">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5">
                @foreach($this->getPhpVersionOptions() as $pkg => $label)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="checkbox"
                            wire:model="selectedPackages"
                            value="{{ $pkg }}"
                            class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500"
                        >
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </x-filament::section>

        <x-filament::section heading="Other Packages">
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                @foreach($this->getOsPackageOptions() as $pkg => $label)
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="checkbox"
                            wire:model="selectedPackages"
                            value="{{ $pkg }}"
                            class="rounded border-gray-300 text-primary-600 shadow-sm focus:ring-primary-500"
                        >
                        <span class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
        </x-filament::section>

        <div class="flex items-center gap-4">
            <x-filament::button
                wire:click="install"
                wire:loading.attr="disabled"
                size="lg"
            >
                <span wire:loading.remove wire:target="install">Install Selected</span>
                <span wire:loading wire:target="install">Installing...</span>
            </x-filament::button>

            @if($selectedPackages)
                <span class="text-sm text-gray-500">{{ count($selectedPackages) }} package(s) selected</span>
            @endif
        </div>

        @if($output)
            <x-filament::section heading="Output">
                <pre class="text-xs font-mono bg-gray-900 text-green-400 p-4 rounded-lg overflow-auto max-h-64">{{ $output }}</pre>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
