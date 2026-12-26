<x-layouts::auth title="ثبت‌نام">
    <div class="auth-shell">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-gray-900">ساخت حساب</h1>
            <p class="mt-3 text-sm leading-6 text-gray-500">برای مدیریت نوبت‌ها ثبت‌نام کنید</p>
        </div>

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="auth-form">
            @csrf

            <x-nobatyar.auth-field
                label="نام"
                name="name"
                type="text"
                :value="old('name')"
                placeholder="نام و نام خانوادگی"
                required
                autofocus
                autocomplete="name"
            />

            <x-nobatyar.auth-field
                label="شماره تلفن"
                name="phone"
                type="tel"
                :value="old('phone')"
                placeholder="۰۹۱۲۳۴۵۶۷۸۹"
                required
                autocomplete="tel"
                dir="ltr"
            />

            <x-nobatyar.auth-field
                label="رمز عبور"
                name="password"
                type="password"
                required
                autocomplete="new-password"
            />

            <x-nobatyar.auth-field
                label="تکرار رمز عبور"
                name="password_confirmation"
                type="password"
                required
                autocomplete="new-password"
            />

            <div class="auth-submit">
                <button type="submit" class="w-full rounded-2xl bg-black py-4 text-base font-medium text-white" data-test="register-user-button">
                    ثبت‌نام
                </button>
            </div>
        </form>

        <p class="auth-footer text-sm text-gray-500">
            قبلاً حساب ساخته‌اید؟
            <a href="{{ route('login') }}" class="font-medium text-black" wire:navigate>ورود</a>
        </p>
    </div>
</x-layouts::auth>