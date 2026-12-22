<x-layouts::app :title="$title ?? 'نوبت‌یار'">
    <div class="mx-auto flex w-full max-w-lg flex-1 flex-col gap-4 pb-24 lg:max-w-4xl lg:pb-4">
        {{ $slot }}
    </div>

    <x-nobatyar.bottom-nav />
</x-layouts::app>