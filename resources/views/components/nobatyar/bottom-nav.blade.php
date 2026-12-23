@php
    $items = [
        ['route' => 'dashboard', 'icon' => 'home', 'match' => 'dashboard'],
        ['route' => 'appointments.index', 'icon' => 'calendar', 'match' => 'appointments.*'],
        ['route' => 'customers.index', 'icon' => 'users', 'match' => 'customers.*'],
        ['route' => 'services.index', 'icon' => 'scissors', 'match' => 'services.*'],
        ['route' => 'business.settings', 'icon' => 'cog', 'match' => ['business.settings', 'profile.edit', 'security.edit']],
    ];
@endphp

<nav class="lg:hidden fixed bottom-4 left-1/2 -translate-x-1/2 bg-black text-white rounded-full px-2 py-2 flex gap-1 shadow-2xl z-30">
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
                'nav-item w-12 h-12 rounded-full flex items-center justify-center no-underline',
                'active bg-white text-black' => $isActive,
                'text-gray-400' => ! $isActive,
            ])
        >
            <x-nobatyar.icon :name="$item['icon']" class="icon" />
        </a>
    @endforeach
</nav>
