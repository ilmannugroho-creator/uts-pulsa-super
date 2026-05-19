<x-filament-panels::page>
    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        @foreach ($this->getStats() as $label => $value)
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $label }}</div>
                <div class="mt-2 text-2xl font-semibold text-gray-950 dark:text-white">
                    @if ($label === 'Total Revenue')
                        Rp {{ number_format($value, 0, ',', '.') }}
                    @else
                        {{ number_format($value, 0, ',', '.') }}
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
