@php
    use App\Support\PersianDate;
@endphp

<div class="min-h-screen bg-gray-50 pb-24 lg:pb-0">
    <div class="gradient-bg px-5 pt-6 pb-8 lg:px-8">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-bold lg:text-2xl">نوبت‌ها</h2>
            <a href="{{ route('appointments.book') }}" wire:navigate class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                <x-nobatyar.icon name="calendar" class="w-5 h-5" />
            </a>
        </div>
        <div class="flex gap-2 mt-4">
            @foreach (['day' => 'روز', 'week' => 'هفته', 'month' => 'ماه'] as $key => $label)
                <button
                    type="button"
                    wire:key="period-{{ $key }}"
                    wire:click="setPeriod('{{ $key }}')"
                    @class([
                        'px-5 py-2 rounded-full text-sm',
                        'bg-black text-white' => $period === $key,
                        'bg-white/50' => $period !== $key,
                    ])
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>
        <div class="flex justify-between items-center mt-6 max-w-md">
            <button type="button" wire:click="previous" class="w-8 h-8 bg-white rounded-full">‹</button>
            <div class="font-semibold">{{ $monthLabel }}</div>
            <button type="button" wire:click="next" class="w-8 h-8 bg-white rounded-full">›</button>
        </div>
        <div class="flex justify-between mt-4 max-w-md">
            @foreach ($weekDays as $day)
                <div wire:key="cal-{{ $day->toDateString() }}" class="text-center">
                    <div class="text-xs text-gray-600 mb-1">{{ PersianDate::weekdayShort($day) }}</div>
                    <button
                        type="button"
                        wire:click="selectDate('{{ $day->toDateString() }}')"
                        @class([
                            'day-btn w-10 h-10 rounded-full',
                            'bg-black text-white' => $selectedDate === $day->toDateString(),
                            'bg-white/60' => $selectedDate !== $day->toDateString(),
                        ])
                    >
                        {{ PersianDate::day($day) }}
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-t-3xl -mt-4 px-5 pt-6 pb-8 min-h-[60vh] lg:rounded-none lg:px-8">
        <div class="space-y-4 lg:grid lg:grid-cols-2 xl:grid-cols-3 lg:gap-4 lg:space-y-0">
            @forelse ($appointments as $appointment)
                <div wire:key="appt-{{ $appointment->id }}" class="flex gap-3" x-data="{ open: false }">
                    <div class="text-sm text-gray-500 w-12 pt-3">{{ PersianDate::time($appointment->start_time) }}</div>
                    <div class="flex-1 bg-white border border-gray-100 rounded-2xl p-4 shadow-sm">
                        <div class="flex justify-between items-start">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-gray-100 rounded-full flex items-center justify-center">
                                    <x-nobatyar.icon name="user" class="w-4 h-4 text-gray-500" />
                                </div>
                                <div>
                                    <div class="font-medium">{{ $appointment->customer->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $appointment->services->pluck('title')->join(' + ') }}</div>
                                </div>
                            </div>
                            <div class="relative">
                                <button type="button" class="text-gray-400" @click="open = !open">⋮</button>
                                <div
                                    x-show="open"
                                    x-cloak
                                    @click.outside="open = false"
                                    class="absolute left-0 top-6 z-10 w-36 rounded-2xl border border-gray-100 bg-white p-2 text-sm shadow-lg"
                                >
                                    @if (! in_array($appointment->status->value, ['cancelled', 'completed'], true))
                                        <button type="button" class="block w-full rounded-xl px-3 py-2 text-right" wire:click="complete({{ $appointment->id }})">انجام شد</button>
                                        <button type="button" class="block w-full rounded-xl px-3 py-2 text-right text-red-500" wire:click="openCancel({{ $appointment->id }})">لغو</button>
                                    @endif
                                    <div class="px-3 py-2 text-gray-400">{{ $appointment->status->label() }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="text-xs text-gray-400 mt-2">{{ PersianDate::time($appointment->start_time) }} - {{ PersianDate::time($appointment->end_time) }}</div>
                    </div>
                </div>
            @empty
                <p class="text-center text-gray-400 col-span-full">نوبتی نیست</p>
            @endforelse
        </div>
    </div>

    @if ($showCancelModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-3xl p-6 w-full max-w-sm">
                <h3 class="font-semibold mb-2">تأیید لغو</h3>
                <p class="text-sm text-gray-500 mb-4">آیا از لغو این نوبت اطمینان دارید؟</p>
                <textarea wire:model="reason" rows="2" class="mb-4 w-full rounded-2xl border border-gray-200 px-4 py-3 text-sm" placeholder="دلیل (اختیاری)"></textarea>
                @error('reason')
                    <p class="mb-3 text-sm text-red-500">{{ $message }}</p>
                @enderror
                <div class="flex gap-3">
                    <button type="button" wire:click="closeCancel" class="flex-1 border py-3 rounded-2xl">انصراف</button>
                    <button type="button" wire:click="cancel" class="flex-1 bg-red-500 text-white py-3 rounded-2xl">لغو نوبت</button>
                </div>
            </div>
        </div>
    @endif
</div>
