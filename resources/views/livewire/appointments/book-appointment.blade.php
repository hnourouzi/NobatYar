<div class="min-h-screen bg-white lg:p-8 pb-24 lg:pb-8">
    <div class="px-5 py-4 flex items-center gap-3 border-b lg:border-0 lg:px-0">
        <a href="{{ route('dashboard') }}" wire:navigate class="text-2xl lg:hidden">←</a>
        <h2 class="font-semibold text-lg lg:text-2xl">ثبت نوبت جدید</h2>
    </div>

    <form wire:submit="book" class="p-5 space-y-5 max-w-lg lg:p-0 lg:mt-6">
        <div>
            <label class="block text-sm font-medium mb-1.5">نام مشتری</label>
            <input type="text" wire:model="customer_name" class="w-full border border-gray-200 rounded-2xl px-4 py-3" placeholder="نام و نام خانوادگی">
            @error('customer_name')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">شماره تماس</label>
            <input type="tel" wire:model="customer_phone" dir="ltr" class="w-full border border-gray-200 rounded-2xl px-4 py-3" placeholder="۰۹۱۲...">
            @error('customer_phone')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-2">خدمات</label>
            <div class="flex flex-wrap gap-2">
                @foreach ($services as $service)
                    <button
                        type="button"
                        wire:key="service-{{ $service->id }}"
                        wire:click="toggleService({{ $service->id }})"
                        @class([
                            'px-4 py-2 border border-gray-200 rounded-full text-sm',
                            'bg-black text-white' => in_array($service->id, $service_ids, true),
                        ])
                    >
                        {{ $service->title }}
                    </button>
                @endforeach
            </div>
            @error('service_ids')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1.5">تاریخ</label>
            <input type="date" wire:model.live="appointment_date" class="w-full border border-gray-200 rounded-2xl px-4 py-3">
            @error('appointment_date')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-2">ساعت‌های خالی</label>
            @if ($availableSlots === [])
                <p class="text-sm text-gray-400">ابتدا خدمات و تاریخ را انتخاب کنید.</p>
            @else
                <div class="grid grid-cols-3 gap-2">
                    @foreach ($availableSlots as $slot)
                        <button
                            type="button"
                            wire:key="slot-{{ $slot }}"
                            wire:click="selectTime('{{ $slot }}')"
                            @class([
                                'slot-btn border border-gray-200 rounded-2xl py-2.5 text-sm',
                                'bg-black text-white' => $start_time === $slot,
                            ])
                        >
                            {{ $slot }}
                        </button>
                    @endforeach
                </div>
            @endif
            @error('start_time')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="w-full bg-black text-white py-4 rounded-2xl font-medium" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="book">ثبت نوبت</span>
            <span wire:loading wire:target="book">در حال ثبت...</span>
        </button>
    </form>
</div>
