<div class="flex flex-col gap-6 p-4">
    <flux:heading size="xl">تنظیمات کسب‌وکار</flux:heading>

    <form wire:submit="save" class="flex flex-col gap-5">
        <flux:field>
            <flux:label>فاصله بین نوبت‌ها (دقیقه)</flux:label>
            <flux:input type="number" min="0" max="120" wire:model="appointment_gap_minutes" class="min-h-11" dir="ltr" />
            <flux:error name="appointment_gap_minutes" />
        </flux:field>

        <flux:field>
            <flux:label>شروع کار</flux:label>
            <flux:input type="time" wire:model="working_start_time" class="min-h-11" dir="ltr" />
            <flux:error name="working_start_time" />
        </flux:field>

        <flux:field>
            <flux:label>پایان کار</flux:label>
            <flux:input type="time" wire:model="working_end_time" class="min-h-11" dir="ltr" />
            <flux:error name="working_end_time" />
        </flux:field>

        <flux:button type="submit" variant="primary" class="min-h-12 w-full">ذخیره تنظیمات</flux:button>
    </form>
</div>