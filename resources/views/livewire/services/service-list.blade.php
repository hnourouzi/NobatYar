@php
    use App\Support\PersianDate;
@endphp

<div class="min-h-screen bg-gray-50 pb-24 lg:pb-0">
    <div class="gradient-bg px-5 pt-6 pb-10 lg:px-8">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-bold lg:text-2xl">خدمات</h2>
            <button type="button" wire:click="openCreate" class="bg-black text-white text-sm px-4 py-2 rounded-full">+ افزودن</button>
        </div>
        <p class="text-sm opacity-70 mt-1">مدیریت خدمات سالن</p>
    </div>
    <div class="bg-white rounded-t-3xl -mt-6 px-5 pt-6 pb-8 min-h-[70vh] lg:rounded-none lg:px-8">
        <div class="space-y-3 lg:grid lg:grid-cols-2 xl:grid-cols-3 lg:gap-4 lg:space-y-0">
            @forelse ($services as $service)
                <div wire:key="svc-{{ $service->id }}" class="bg-gray-50 border border-gray-100 rounded-2xl p-4 flex justify-between items-center">
                    <div>
                        <div class="font-medium">{{ $service->title }}</div>
                        <div class="text-sm text-gray-500">{{ PersianDate::digits($service->duration) }} دقیقه • {{ PersianDate::digits(number_format($service->price)) }} تومان</div>
                    </div>
                    <div class="flex gap-3 text-sm">
                        <button type="button" wire:click="openEdit({{ $service->id }})" class="text-gray-600">ویرایش</button>
                        <button type="button" wire:click="confirmDelete({{ $service->id }})" class="text-red-500">حذف</button>
                    </div>
                </div>
            @empty
                <p class="text-gray-400 text-center py-6 col-span-full">هنوز خدمتی تعریف نشده است.</p>
            @endforelse
        </div>
    </div>

    @if ($showFormModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-3xl p-6 w-full max-w-md">
                <h3 class="font-semibold mb-5 text-lg">{{ $editingId ? 'ویرایش خدمت' : 'افزودن خدمت' }}</h3>
                <form wire:submit="save" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium mb-1.5">عنوان خدمت</label>
                        <input type="text" wire:model="title" class="w-full border border-gray-200 rounded-2xl px-4 py-3">
                        @error('title')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1.5">قیمت (تومان)</label>
                        <input type="number" wire:model="price" class="w-full border border-gray-200 rounded-2xl px-4 py-3">
                        @error('price')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1.5">مدت زمان (دقیقه)</label>
                        <input type="number" wire:model="duration" class="w-full border border-gray-200 rounded-2xl px-4 py-3">
                        @error('duration')
                            <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex gap-3 pt-2">
                        <button type="button" wire:click="closeForm" class="flex-1 border py-3 rounded-2xl">انصراف</button>
                        <button type="submit" class="flex-1 bg-black text-white py-3 rounded-2xl">ذخیره</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if ($showDeleteModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-3xl p-6 w-full max-w-sm">
                <h3 class="font-semibold mb-2">تأیید حذف</h3>
                <p class="text-sm text-gray-500 mb-6">حذف این خدمت؟</p>
                <div class="flex gap-3">
                    <button type="button" wire:click="closeDelete" class="flex-1 border py-3 rounded-2xl">انصراف</button>
                    <button type="button" wire:click="delete" class="flex-1 bg-red-500 text-white py-3 rounded-2xl">حذف</button>
                </div>
            </div>
        </div>
    @endif
</div>
