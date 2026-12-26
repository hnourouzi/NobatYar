@php
    use App\Support\PersianDate;
@endphp

<x-nobatyar.page-shell title="مشتریان" subtitle="لیست و جستجوی مشتریان">
    <input
        type="text"
        wire:model.live.debounce.300ms="search"
        placeholder="جستجوی نام یا شماره..."
        class="mb-5 w-full max-w-md rounded-2xl border border-gray-200 px-4 py-3"
    >
    <div class="space-y-3 lg:grid lg:grid-cols-2 xl:grid-cols-3 lg:gap-4 lg:space-y-0">
        @forelse ($customers as $customer)
            <a
                href="{{ route('customers.show', $customer) }}"
                wire:navigate
                wire:key="cust-{{ $customer->id }}"
                class="block cursor-pointer rounded-2xl border border-gray-100 bg-gray-50 p-4 transition hover:border-gray-300"
            >
                <div class="flex items-center gap-3">
                    <div class="flex size-10 items-center justify-center rounded-full bg-yellow-100">
                        <x-nobatyar.icon name="user" class="size-5 text-yellow-700" />
                    </div>
                    <div>
                        <div class="font-medium">{{ $customer->name }}</div>
                        <div class="text-sm text-gray-500">{{ $customer->phone }} • {{ PersianDate::digits($customer->appointments_count) }} نوبت</div>
                    </div>
                </div>
            </a>
        @empty
            <p class="col-span-full py-6 text-center text-gray-400">مشتری‌ای یافت نشد</p>
        @endforelse
    </div>
</x-nobatyar.page-shell>