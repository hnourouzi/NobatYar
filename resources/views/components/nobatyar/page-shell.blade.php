@props([
    'title' => null,
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'min-h-screen bg-gray-50 pb-24 lg:pb-0']) }}>
    <div class="gradient-bg px-5 pt-6 pb-10 lg:px-8">
        @if (isset($header))
            {{ $header }}
        @elseif (filled($title))
            <h2 class="text-xl font-bold lg:text-2xl">{{ $title }}</h2>
            @if (filled($subtitle))
                <p class="mt-1 text-sm opacity-70">{{ $subtitle }}</p>
            @endif
        @endif
    </div>

    <div class="min-h-[70vh] -mt-6 rounded-t-3xl bg-white px-5 pt-6 pb-8 lg:rounded-none lg:px-8">
        {{ $slot }}
    </div>
</div>