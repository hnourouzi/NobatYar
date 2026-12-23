<div class="min-h-screen bg-gray-50 pb-24 lg:pb-0">
    <div class="gradient-bg px-5 pt-6 pb-10 lg:px-8">
        <h2 class="text-xl font-bold lg:text-2xl">تنظیمات</h2>
        <p class="text-sm opacity-70 mt-1">پیکربندی سیستم نوبت‌دهی</p>
    </div>
    <div class="bg-white rounded-t-3xl -mt-6 px-5 pt-6 pb-8 min-h-[70vh] space-y-5 max-w-lg lg:rounded-none lg:px-8 lg:max-w-md">
        <form wire:submit="save" class="space-y-5">
            <div>
                <label class="block text-sm font-medium mb-1.5">فاصله بین نوبت‌ها (دقیقه)</label>
                <input type="number" wire:model="appointment_gap_minutes" class="w-full border border-gray-200 rounded-2xl px-4 py-3">
                @error('appointment_gap_minutes')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">ساعت شروع کار</label>
                <input type="time" wire:model="working_start_time" class="w-full border border-gray-200 rounded-2xl px-4 py-3">
                @error('working_start_time')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1.5">ساعت پایان کار</label>
                <input type="time" wire:model="working_end_time" class="w-full border border-gray-200 rounded-2xl px-4 py-3">
                @error('working_end_time')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="w-full bg-black text-white py-4 rounded-2xl font-medium">ذخیره تنظیمات</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full border border-gray-200 py-3 rounded-2xl text-sm text-gray-600">خروج از حساب</button>
        </form>
    </div>
</div>
