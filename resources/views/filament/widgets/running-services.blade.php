<x-filament-widgets::widget>
    <x-filament::section heading="Running Services">
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
            @foreach($this->getServices() as $service)
                <div class="flex flex-col items-center gap-2 p-4 rounded-xl border border-gray-200 dark:border-gray-700">
                    @if($service['running'])
                        <div class="w-3 h-3 rounded-full bg-success-500 animate-pulse"></div>
                    @else
                        <div class="w-3 h-3 rounded-full bg-gray-300 dark:bg-gray-600"></div>
                    @endif
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $service['name'] }}</span>
                    <span class="text-xs {{ $service['running'] ? 'text-success-600 dark:text-success-400' : 'text-gray-400' }}">
                        {{ $service['running'] ? 'running' : 'stopped' }}
                    </span>
                </div>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
