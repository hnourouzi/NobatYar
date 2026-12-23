@php
    use App\Support\PersianDate;
@endphp

<div class="min-h-screen bg-white lg:p-8 pb-24 lg:pb-8">
    <div class="px-5 py-4 flex items-center gap-3 border-b lg:border-0 lg:px-0">
        <a href="{{ route('customers.index') }}" wire:navigate class="text-2xl">←</a>
        <h2 class="font-semibold text-lg lg:text-2xl">جزئیات مشتری</h2>
    </div>
    <div class="p-5 lg:p-0 lg:mt-6 max-w-2xl">
        <div class="bg-yellow-50 rounded-3xl p-6 mb-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-yellow-200 rounded-full flex items-center justify-center">
                    <x-nobatyar.icon name="user" class="w-7 h-7 text-yellow-800" />
                </div>
                <div>
                    <h2 class="text-xl font-bold">{{ $customer->name }}</h2>
                    <p class="text-gray-600">{{ $customer->phone }}</p>
                </div>
            </div>
            <p class="text-sm mt-4 text-gray-600">{{ PersianDate::digits($customer->appointments->count()) }} نوبت ثبت‌شده</p>
        </div>
        <h3 class="font-medium mb-3">نوبت‌های مشتری</h3>
        <div class="space-y-3">
            @forelse ($customer->appointments as $appointment)
                <div wire:key="cust-appt-{{ $appointment->id }}" class="bg-gray-50 rounded-2xl p-4">
                    <div class="font-medium">{{ $appointment->appointment_date->format('Y-m-d') }} • {{ PersianDate::time($appointment->start_time) }}</div>
                    <div class="text-sm text-gray-500 mt-1">{{ $appointment->services->pluck('title')->join('، ') }}</div>
                    <div class="text-xs mt-1 text-gray-400">{{ $appointment->status->label() }}</div>
                </div>
            @empty
                <p class="text-gray-400">نوبتی ثبت نشده</p>
            @endforelse
        </div>
    </div>
</div>
