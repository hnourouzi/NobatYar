<div class="flex flex-col gap-6 p-4">
    <div class="flex items-center justify-between gap-3">
        <flux:heading size="xl">سلام، {{ auth()->user()->name }}</flux:heading>
        <flux:button :href="route('appointments.book')" icon="plus" variant="primary" wire:navigate class="min-h-11">
            نوبت جدید
        </flux:button>
    </div>

    <div class="grid grid-cols-2 gap-3">
        <flux:card class="!p-4">
            <flux:text class="text-zinc-500">امروز</flux:text>
            <flux:heading size="2xl" class="mt-1">{{ $stats['today'] }}</flux:heading>
        </flux:card>
        <flux:card class="!p-4">
            <flux:text class="text-zinc-500">پیش‌رو</flux:text>
            <flux:heading size="2xl" class="mt-1">{{ $stats['upcoming'] }}</flux:heading>
        </flux:card>
    </div>

    <div>
        <div class="mb-3 flex items-center justify-between">
            <flux:heading size="lg">نوبت‌های امروز</flux:heading>
            <flux:link :href="route('appointments.index')" wire:navigate>همه</flux:link>
        </div>

        @forelse ($todayAppointments as $appointment)
            <flux:card wire:key="today-{{ $appointment->id }}" class="mb-3 !p-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <flux:heading>{{ $appointment->customer->name }}</flux:heading>
                        <flux:text class="mt-1 text-zinc-500">
                            {{ \Illuminate\Support\Str::substr($appointment->start_time, 0, 5) }}
                            —
                            {{ $appointment->services->pluck('title')->join('، ') }}
                        </flux:text>
                    </div>
                    <flux:badge>{{ $appointment->status->value }}</flux:badge>
                </div>
            </flux:card>
        @empty
            <flux:callout>برای امروز نوبتی ثبت نشده است.</flux:callout>
        @endforelse
    </div>
</div>