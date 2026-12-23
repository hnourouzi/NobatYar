<x-nobatyar.page-shell title="تنظیمات" subtitle="پیکربندی سیستم نوبت‌دهی">
    <form wire:submit="save" class="space-y-5 lg:max-w-2xl">
        <div>
            <label class="mb-1.5 block text-sm font-medium">فاصله بین نوبت‌ها (دقیقه)</label>
            <input
                type="number"
                wire:model="appointment_gap_minutes"
                class="w-full max-w-md rounded-2xl border border-gray-200 px-4 py-3 lg:max-w-xs"
            >
            @error('appointment_gap_minutes')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid gap-5 lg:max-w-2xl lg:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-sm font-medium">ساعت شروع کار</label>
                <input type="time" wire:model="working_start_time" class="w-full rounded-2xl border border-gray-200 px-4 py-3">
                @error('working_start_time')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="mb-1.5 block text-sm font-medium">ساعت پایان کار</label>
                <input type="time" wire:model="working_end_time" class="w-full rounded-2xl border border-gray-200 px-4 py-3">
                @error('working_end_time')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <button type="submit" class="w-full max-w-md rounded-2xl bg-black py-4 font-medium text-white lg:max-w-xs">
            ذخیره تنظیمات
        </button>
    </form>

    <div class="mt-10 border-t border-gray-100 pt-8 lg:max-w-4xl">
        <h3 class="mb-4 text-sm font-semibold text-gray-800">حساب و دسترسی</h3>
        <div class="space-y-3 lg:grid lg:grid-cols-2 lg:gap-4 lg:space-y-0">
            <a
                href="{{ route('profile.edit') }}"
                wire:navigate
                class="flex items-center justify-between rounded-2xl border border-gray-100 bg-gray-50 p-4 text-sm text-gray-800 no-underline transition hover:border-gray-300"
            >
                <span>پروفایل، امنیت و ظاهر</span>
                <span class="text-gray-400">‹</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full rounded-2xl border border-gray-100 bg-gray-50 p-4 text-right text-sm text-gray-600 transition hover:border-gray-300"
                >
                    خروج از حساب
                </button>
            </form>
        </div>
    </div>
</x-nobatyar.page-shell>