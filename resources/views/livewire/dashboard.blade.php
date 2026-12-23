@php
    use App\Support\PersianDate;
@endphp

<div class="gradient-bg min-h-screen lg:min-h-0 lg:rounded-none pb-24 lg:pb-0">
    <div class="px-5 pt-6 pb-4 flex justify-between items-center lg:px-8">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-black rounded-full flex items-center justify-center text-white text-sm font-bold lg:hidden">ن</div>
            <div class="lg:hidden">
                <div class="font-bold text-lg">نوبت‌یار</div>
                <div class="text-xs opacity-70">سالن آرایش</div>
            </div>
            <h1 class="hidden lg:block text-2xl font-bold">داشبورد</h1>
        </div>
        <a href="{{ route('appointments.index') }}" wire:navigate class="w-10 h-10 bg-black text-white rounded-full flex items-center justify-center">
            <x-nobatyar.icon name="bell" class="icon" />
        </a>
    </div>

    <div class="px-5 mt-4 lg:px-8 lg:mt-2">
        <h2 class="text-2xl font-bold leading-tight lg:text-3xl">امروز چه کاری<br class="lg:hidden"> می‌خوای انجام بدی؟</h2>
    </div>

    <div class="px-5 mt-6 grid grid-cols-2 gap-3 lg:px-8 lg:grid-cols-4 lg:gap-4">
        <div class="bg-white rounded-3xl p-4 shadow-sm">
            <div class="w-10 h-10 bg-black rounded-full flex items-center justify-center text-white mb-3">
                <x-nobatyar.icon name="scissors" class="w-5 h-5" />
            </div>
            <div class="font-semibold">{{ $featuredService?->title ?? 'ثبت نوبت' }}</div>
            <div class="text-xs text-gray-500 mt-1">
                @if ($featuredService)
                    {{ PersianDate::digits($featuredService->duration) }} دقیقه
                @else
                    خدمتی تعریف نشده
                @endif
            </div>
            <a href="{{ route('appointments.book') }}" wire:navigate class="mt-3 w-full bg-black text-white text-sm py-2.5 rounded-full block text-center">ثبت نوبت</a>
        </div>
        <div class="bg-white/80 rounded-3xl p-4">
            <div class="text-xs text-gray-500">نوبت بعدی</div>
            @if ($nextAppointment)
                <div class="font-medium mt-1">
                    {{ $nextAppointment->appointment_date->isToday() ? 'امروز' : PersianDate::monthYear($nextAppointment->appointment_date) }}
                    {{ PersianDate::time($nextAppointment->start_time) }}
                </div>
                <div class="text-xs text-gray-500">{{ $nextAppointment->services->pluck('title')->join(' + ') }}</div>
            @else
                <div class="font-medium mt-1">نوبتی نیست</div>
                <div class="text-xs text-gray-500">برای امروز</div>
            @endif
        </div>
    </div>

    <div class="mt-8 bg-white rounded-t-3xl min-h-[50vh] px-5 pt-6 pb-8 lg:rounded-none lg:mt-6 lg:px-8">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold">نوبت‌های امروز</h3>
            <span class="text-sm text-gray-500">{{ PersianDate::digits($todayCount) }} نوبت</span>
        </div>
        <div class="space-y-3 lg:grid lg:grid-cols-2 xl:grid-cols-3 lg:gap-4 lg:space-y-0">
            @forelse ($todayAppointments as $appointment)
                <div wire:key="today-{{ $appointment->id }}" class="flex items-center gap-3 bg-gray-50 rounded-2xl p-3">
                    <div class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center">
                        <x-nobatyar.icon name="user" class="w-5 h-5 text-gray-500" />
                    </div>
                    <div class="flex-1">
                        <div class="font-medium">{{ $appointment->customer->name }}</div>
                        <div class="text-xs text-gray-500">{{ $appointment->services->pluck('title')->join(' + ') }}</div>
                    </div>
                    <div class="text-sm font-medium">{{ PersianDate::time($appointment->start_time) }}</div>
                </div>
            @empty
                <p class="text-center text-gray-400 py-6 col-span-full">نوبتی نیست</p>
            @endforelse
        </div>
    </div>
</div>
