<div class="flex flex-col gap-6 p-4">
    <flux:heading size="xl">رزرو نوبت</flux:heading>

    <form wire:submit="book" class="flex flex-col gap-5">
        <flux:switch wire:model.live="useExistingCustomer" label="انتخاب مشتری موجود" />

        @if ($useExistingCustomer)
            <flux:field>
                <flux:label>مشتری</flux:label>
                <flux:select wire:model="customer_id" placeholder="انتخاب کنید">
                    @foreach ($customers as $customer)
                        <flux:select.option :value="$customer->id">{{ $customer->name }} — {{ $customer->phone }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="customer_id" />
            </flux:field>
        @else
            <flux:field>
                <flux:label>نام مشتری</flux:label>
                <flux:input wire:model="customer_name" class="min-h-11" />
                <flux:error name="customer_name" />
            </flux:field>
            <flux:field>
                <flux:label>شماره تماس</flux:label>
                <flux:input type="tel" wire:model="customer_phone" class="min-h-11" dir="ltr" />
                <flux:error name="customer_phone" />
            </flux:field>
        @endif

        <flux:field>
            <flux:label>خدمات</flux:label>
            <div class="flex flex-col gap-2">
                @foreach ($services as $service)
                    <label wire:key="service-{{ $service->id }}" class="flex min-h-12 items-center gap-3 rounded-lg border border-zinc-200 px-3 dark:border-zinc-700">
                        <flux:checkbox wire:model.live="service_ids" :value="$service->id" />
                        <span class="flex-1 text-sm">
                            {{ $service->title }}
                            <span class="text-zinc-500">({{ $service->duration }} دقیقه)</span>
                        </span>
                        <span class="text-sm font-medium" dir="ltr">{{ number_format($service->price) }}</span>
                    </label>
                @endforeach
            </div>
            <flux:error name="service_ids" />
        </flux:field>

        <flux:field>
            <flux:label>تاریخ</flux:label>
            <flux:input type="date" wire:model.live="appointment_date" class="min-h-11" />
            <flux:error name="appointment_date" />
        </flux:field>

        <flux:field>
            <flux:label>ساعت</flux:label>
            @if ($availableSlots === [])
                <flux:text class="text-zinc-500">ابتدا خدمات و تاریخ را انتخاب کنید.</flux:text>
            @else
                <div class="grid grid-cols-3 gap-2 sm:grid-cols-4">
                    @foreach ($availableSlots as $slot)
                        <button
                            type="button"
                            wire:key="slot-{{ $slot }}"
                            wire:click="$set('start_time', '{{ $slot }}')"
                            @class([
                                'min-h-11 rounded-lg border text-sm font-medium transition',
                                'border-zinc-900 bg-zinc-900 text-white dark:border-white dark:bg-white dark:text-zinc-900' => $start_time === $slot,
                                'border-zinc-200 hover:border-zinc-400 dark:border-zinc-700' => $start_time !== $slot,
                            ])
                        >
                            {{ $slot }}
                        </button>
                    @endforeach
                </div>
            @endif
            <flux:error name="start_time" />
        </flux:field>

        <flux:field>
            <flux:label>یادداشت</flux:label>
            <flux:textarea wire:model="notes" rows="3" />
            <flux:error name="notes" />
        </flux:field>

        <flux:button type="submit" variant="primary" class="min-h-12 w-full text-base" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="book">ثبت نوبت</span>
            <span wire:loading wire:target="book">در حال ثبت...</span>
        </flux:button>
    </form>
</div>