<div class="flex flex-col gap-6 p-4">
    <flux:heading size="xl">{{ $service ? 'ویرایش خدمت' : 'خدمت جدید' }}</flux:heading>

    <form wire:submit="save" class="flex flex-col gap-5">
        <flux:field>
            <flux:label>عنوان</flux:label>
            <flux:input wire:model="title" class="min-h-11" />
            <flux:error name="title" />
        </flux:field>

        <flux:field>
            <flux:label>قیمت</flux:label>
            <flux:input type="number" min="0" step="1000" wire:model="price" class="min-h-11" dir="ltr" />
            <flux:error name="price" />
        </flux:field>

        <flux:field>
            <flux:label>مدت (دقیقه)</flux:label>
            <flux:input type="number" min="5" step="5" wire:model="duration" class="min-h-11" dir="ltr" />
            <flux:error name="duration" />
        </flux:field>

        <flux:switch wire:model="is_active" label="فعال" />

        <div class="flex gap-2">
            <flux:button type="submit" variant="primary" class="min-h-12 flex-1">ذخیره</flux:button>
            <flux:button :href="route('services.index')" wire:navigate class="min-h-12">انصراف</flux:button>
        </div>
    </form>
</div>