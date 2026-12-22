<div class="flex flex-col gap-4 p-4">
    <div class="flex items-center justify-between gap-3">
        <flux:heading size="xl">نوبت‌ها</flux:heading>
        <flux:button :href="route('appointments.book')" icon="plus" size="sm" variant="primary" wire:navigate />
    </div>

    <div class="flex gap-2 overflow-x-auto pb-1">
        @foreach (['today' => 'امروز', 'upcoming' => 'پیش‌رو', 'all' => 'همه'] as $key => $label)
            <flux:button
                wire:key="filter-{{ $key }}"
                wire:click="setFilter('{{ $key }}')"
                :variant="$filter === $key ? 'primary' : 'ghost'"
                class="min-h-10 shrink-0"
            >
                {{ $label }}
            </flux:button>
        @endforeach
    </div>

    <div class="flex flex-col gap-3">
        @forelse ($appointments as $appointment)
            <flux:card wire:key="appt-{{ $appointment->id }}" class="!p-4">
                <div class="flex flex-col gap-3">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <flux:heading>{{ $appointment->customer->name }}</flux:heading>
                            <flux:text class="mt-1 text-zinc-500">
                                {{ $appointment->appointment_date->format('Y/m/d') }}
                                ·
                                {{ \Illuminate\Support\Str::substr($appointment->start_time, 0, 5) }}
                            </flux:text>
                            <flux:text class="mt-1">{{ $appointment->services->pluck('title')->join('، ') }}</flux:text>
                        </div>
                        <flux:badge>{{ $appointment->status->value }}</flux:badge>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <flux:button size="sm" wire:click="openView({{ $appointment->id }})">جزئیات</flux:button>
                        @if (! in_array($appointment->status->value, ['cancelled', 'completed'], true))
                            <flux:button size="sm" variant="danger" wire:click="openCancel({{ $appointment->id }})">لغو</flux:button>
                            <flux:button size="sm" variant="primary" wire:click="complete({{ $appointment->id }})" wire:confirm="نوبت انجام شد؟">
                                انجام شد
                            </flux:button>
                        @endif
                    </div>
                </div>
            </flux:card>
        @empty
            <flux:callout>نوبتی برای نمایش وجود ندارد.</flux:callout>
        @endforelse
    </div>

    <flux:modal wire:model="showViewModal" class="max-w-md">
        @if ($selectedAppointment)
            <flux:heading size="lg">{{ $selectedAppointment->customer->name }}</flux:heading>
            <flux:text class="mt-2 text-zinc-500">{{ $selectedAppointment->customer->phone }}</flux:text>
            <div class="mt-4 space-y-2 text-sm">
                <p><strong>تاریخ:</strong> {{ $selectedAppointment->appointment_date->format('Y-m-d') }}</p>
                <p><strong>ساعت:</strong> {{ \Illuminate\Support\Str::substr($selectedAppointment->start_time, 0, 5) }} – {{ \Illuminate\Support\Str::substr($selectedAppointment->end_time, 0, 5) }}</p>
                <p><strong>خدمات:</strong> {{ $selectedAppointment->services->pluck('title')->join('، ') }}</p>
                <p><strong>مبلغ:</strong> {{ number_format($selectedAppointment->total_price) }}</p>
                <p><strong>وضعیت:</strong> {{ $selectedAppointment->status->value }}</p>
                @if ($selectedAppointment->notes)
                    <p><strong>یادداشت:</strong> {{ $selectedAppointment->notes }}</p>
                @endif
            </div>
        @endif
    </flux:modal>

    <flux:modal wire:model="showCancelModal" class="max-w-md">
        <form wire:submit="cancel" class="flex flex-col gap-4">
            <flux:heading size="lg">لغو نوبت</flux:heading>
            <flux:field>
                <flux:label>دلیل (اختیاری)</flux:label>
                <flux:textarea wire:model="reason" rows="3" />
                <flux:error name="reason" />
            </flux:field>
            <flux:button type="submit" variant="danger" class="min-h-11">تأیید لغو</flux:button>
        </form>
    </flux:modal>
</div>