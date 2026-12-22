@php
    $items = [
        ['route' => 'dashboard', 'icon' => 'home', 'label' => 'خانه'],
        ['route' => 'appointments.index', 'icon' => 'calendar-days', 'label' => 'نوبت‌ها'],
        ['route' => 'appointments.book', 'icon' => 'plus-circle', 'label' => 'رزرو'],
        ['route' => 'customers.index', 'icon' => 'users', 'label' => 'مشتریان'],
        ['route' => 'services.index', 'icon' => 'queue-list', 'label' => 'خدمات'],
    ];
@endphp

<nav
    class="fixed inset-x-0 bottom-0 z-40 border-t border-zinc-200 bg-white/95 backdrop-blur dark:border-zinc-700 dark:bg-zinc-900/95 lg:hidden"
    aria-label="ناوبری اصلی"
>
    <div class="mx-auto grid max-w-lg grid-cols-5 gap-1 px-2 py-2">
        @foreach ($items as $item)
            @php
                $isActive = match ($item['route']) {
                    'appointments.index' => request()->routeIs('appointments.index'),
                    'appointments.book' => request()->routeIs('appointments.book'),
                    'services.index' => request()->routeIs('services.*'),
                    'customers.index' => request()->routeIs('customers.*'),
                    default => request()->routeIs($item['route']),
                };
            @endphp
            <a
                href="{{ route($item['route']) }}"
                wire:navigate
                @class([
                    'flex min-h-14 flex-col items-center justify-center gap-0.5 rounded-lg px-1 text-xs font-medium transition',
                    'text-zinc-900 dark:text-zinc-100' => $isActive,
                    'text-zinc-500 hover:text-zinc-800 dark:text-zinc-400 dark:hover:text-zinc-200' => ! $isActive,
                ])
            >
                <flux:icon :name="$item['icon']" variant="mini" class="size-6" />
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </div>
</nav>