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
    <body class="min-h-screen bg-gray-100 font-sans antialiased">
        <div class="gradient-bg flex min-h-screen flex-col items-center px-5 py-8 sm:justify-center sm:px-6">
            <a href="{{ route('home') }}" class="mb-8 flex shrink-0 items-center gap-3 no-underline text-black sm:mb-12">
                <div class="flex size-12 items-center justify-center rounded-full bg-black text-lg font-bold text-yellow-400">ن</div>
                <div class="text-right">
                    <div class="text-xl font-bold">نوبت‌یار</div>
                    <div class="text-xs opacity-70">سالن آرایش</div>
                </div>
            </a>
            <div class="mb-8 w-full max-w-md shrink-0 rounded-3xl bg-white px-6 py-9 shadow-sm sm:mb-0 sm:px-10 sm:py-11">
                {{ $slot }}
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
