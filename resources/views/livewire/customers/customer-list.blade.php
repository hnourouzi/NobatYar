<div class="flex flex-col gap-4 p-4">
    <flux:heading size="xl">مشتریان</flux:heading>

    <flux:input
        wire:model.live.debounce.300ms="search"
        placeholder="جستجو با نام یا شماره..."
        icon="magnifying-glass"
        class="min-h-11"
    />

    <div class="flex flex-col gap-3">
        @forelse ($customers as $customer)
            <flux:card wire:key="cust-{{ $customer->id }}" class="!p-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <flux:heading>{{ $customer->name }}</flux:heading>
                        <flux:text class="mt-1" dir="ltr">{{ $customer->phone }}</flux:text>
                    </div>
                    <flux:badge>{{ $customer->appointments_count }} نوبت</flux:badge>
                </div>
            </flux:card>
        @empty
            <flux:callout>مشتری‌ای یافت نشد.</flux:callout>
        @endforelse
    </div>
</div>