@php
    use App\Support\PersianDate;
@endphp

<div class="min-h-screen bg-gray-50 pb-24 lg:pb-0">
    <div class="gradient-bg px-5 pt-6 pb-10 lg:px-8">
        <h2 class="text-xl font-bold lg:text-2xl">مشتریان</h2>
        <p class="text-sm opacity-70 mt-1">لیست و جستجوی مشتریان</p>
    </div>
    <div class="bg-white rounded-t-3xl -mt-6 px-5 pt-6 pb-8 min-h-[70vh] lg:rounded-none lg:px-8">
        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="جستجوی نام یا شماره..."
            class="w-full max-w-md border border-gray-200 rounded-2xl px-4 py-3 mb-5"
        >
        <div class="space-y-3 lg:grid lg:grid-cols-2 xl:grid-cols-3 lg:gap-4 lg:space-y-0">
            @forelse ($customers as $customer)
                <a
                    href="{{ route('customers.show', $customer) }}"
                    wire:navigate
                    wire:key="cust-{{ $customer->id }}"
                    class="bg-gray-50 border border-gray-100 rounded-2xl p-4 cursor-pointer hover:border-gray-300 transition block"
                >
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                            <x-nobatyar.icon name="user" class="w-5 h-5 text-yellow-700" />
                        </div>
                        <div>
                            <div class="font-medium">{{ $customer->name }}</div>
                            <div class="text-sm text-gray-500">{{ $customer->phone }} • {{ PersianDate::digits($customer->appointments_count) }} نوبت</div>
                        </div>
                    </div>
                </a>
            @empty
                <p class="text-gray-400 text-center py-6 col-span-full">مشتری‌ای یافت نشد</p>
            @endforelse
        </div>
    </div>
</div>
