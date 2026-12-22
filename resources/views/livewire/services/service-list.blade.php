<div class="flex flex-col gap-4 p-4">
    <div class="flex items-center justify-between">
        <flux:heading size="xl">خدمات</flux:heading>
        <flux:button :href="route('services.create')" icon="plus" variant="primary" wire:navigate class="min-h-11">جدید</flux:button>
    </div>

    <div class="flex flex-col gap-3">
        @forelse ($services as $service)
            <flux:card wire:key="svc-{{ $service->id }}" class="!p-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <flux:heading>{{ $service->title }}</flux:heading>
                        <flux:text class="mt-1 text-zinc-500">
                            {{ $service->duration }} دقیقه ·
                            <span dir="ltr">{{ number_format($service->price) }}</span>
                        </flux:text>
                    </div>
                    <div class="flex flex-col items-end gap-2">
                        <flux:badge :color="$service->is_active ? 'green' : 'zinc'">{{ $service->is_active ? 'فعال' : 'غیرفعال' }}</flux:badge>
                        <flux:button size="sm" :href="route('services.edit', $service)" wire:navigate>ویرایش</flux:button>
                    </div>
                </div>
            </flux:card>
        @empty
            <flux:callout>هنوز خدمتی تعریف نشده است.</flux:callout>
        @endforelse
    </div>
</div>