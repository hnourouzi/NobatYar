@php
    $items = [
        ['route' => 'dashboard', 'icon' => 'home', 'label' => 'خانه', 'match' => 'dashboard'],
        ['route' => 'appointments.index', 'icon' => 'calendar', 'label' => 'نوبت‌ها', 'match' => 'appointments.*'],
        ['route' => 'customers.index', 'icon' => 'users', 'label' => 'مشتریان', 'match' => 'customers.*'],
        ['route' => 'services.index', 'icon' => 'scissors', 'label' => 'خدمات', 'match' => 'services.*'],
        ['route' => 'business.settings', 'icon' => 'cog', 'label' => 'تنظیمات', 'match' => ['business.settings', 'profile.edit', 'security.edit']],
    ];
@endphp

<aside class="hidden lg:flex lg:flex-col lg:w-72 bg-black text-white p-6 sticky top-0 h-screen">
    <div class="flex items-center gap-3 mb-10">
        <div class="w-10 h-10 bg-yellow-400 text-black rounded-full flex items-center justify-center font-bold">ن</div>
        <div>
            <div class="font-bold text-lg">نوبت‌یار</div>
            <div class="text-xs text-gray-400">سالن آرایش</div>
        </div>
    </div>
    <nav class="space-y-2 flex-1">
        @foreach ($items as $item)
            @php
                $isActive = is_array($item['match'])
                    ? request()->routeIs(...$item['match'])
                    : request()->routeIs($item['match']);
            @endphp
            <a
                href="{{ route($item['route']) }}"
                wire:navigate
                @class([
                    'sidebar-item w-full text-right px-4 py-3 rounded-2xl flex items-center gap-3 text-white no-underline hover:bg-white/10',
                    'bg-white/10' => $isActive,
                ])
            >
                <x-nobatyar.icon :name="$item['icon']" class="icon" />
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</aside>
