@props([
    'heading',
    'subheading' => null,
])

@php
    $navItems = [
        ['route' => 'profile.edit', 'label' => 'پروفایل'],
        ['route' => 'security.edit', 'label' => 'امنیت'],
    ];
@endphp

<x-nobatyar.page-shell title="تنظیمات حساب" subtitle="پروفایل و امنیت">
    <a href="{{ route('business.settings') }}" wire:navigate class="mb-6 inline-block text-sm text-gray-500 no-underline hover:text-gray-800">
        بازگشت به تنظیمات کسب‌وکار
    </a>

    <div class="flex flex-col gap-8 lg:flex-row lg:items-start lg:gap-12">
        <nav class="flex gap-2 overflow-x-auto pb-1 lg:w-40 lg:shrink-0 lg:flex-col lg:gap-1 lg:overflow-visible" aria-label="تنظیمات حساب">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    wire:navigate
                    @class([
                        'shrink-0 rounded-full px-4 py-2.5 text-center text-sm font-medium no-underline transition lg:text-right',
                        'bg-black text-white' => request()->routeIs($item['route']),
                        'bg-gray-100 text-gray-700 hover:bg-gray-200' => ! request()->routeIs($item['route']),
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="min-w-0 flex-1">
            <h3 class="text-lg font-semibold text-gray-900">{{ $heading }}</h3>
            @if (filled($subheading))
                <p class="mt-1 text-sm text-gray-500">{{ $subheading }}</p>
            @endif

            <div class="mt-6 lg:max-w-xl">
                {{ $slot }}
            </div>
        </div>
    </div>
</x-nobatyar.page-shell>