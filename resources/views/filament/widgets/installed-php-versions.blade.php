<x-filament-widgets::widget>
    <x-filament::section heading="Installed PHP Versions">
        @php $versions = $this->getInstalledVersions(); @endphp

        @if(empty($versions))
            <p class="text-sm text-gray-500 dark:text-gray-400">No PHP versions detected.</p>
        @else
            <div class="flex flex-wrap gap-2">
                @foreach($versions as $version)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200">
                        PHP {{ $version }}
                    </span>
                @endforeach
            </div>
        @endif
    </x-filament::section>
</x-filament-widgets::widget>
