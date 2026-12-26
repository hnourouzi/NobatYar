<!DOCTYPE html>
<html lang="fa" dir="rtl">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ filled($title ?? null) ? $title.' - نوبت‌یار' : 'نوبت‌یار' }}</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-100 font-sans antialiased">
        <div class="min-h-screen lg:flex">
            <x-nobatyar.sidebar />

            <div class="relative mx-auto w-full min-w-0 max-w-md flex-1 lg:mx-0 lg:max-w-none">
                @if (session('success'))
                    <div class="fixed top-4 left-1/2 z-40 w-[min(90%,24rem)] -translate-x-1/2 rounded-2xl bg-black px-4 py-3 text-center text-sm text-white shadow-lg">
                        {{ session('success') }}
                    </div>
                @endif

                {{ $slot }}

                <x-nobatyar.bottom-nav />
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
