<x-layouts::auth title="ورود">
    <div class="auth-shell">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-gray-900">ورود به حساب</h1>
            <p class="mt-3 text-sm leading-6 text-gray-500">شماره تلفن و رمز عبور را وارد کنید</p>
        </div>

        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login.store') }}" class="auth-form">
            @csrf

            <x-nobatyar.auth-field
                label="شماره تلفن"
                name="phone"
                type="tel"
                :value="old('phone')"
                placeholder="۰۹۱۲۳۴۵۶۷۸۹"
                required
                autofocus
                autocomplete="username"
                dir="ltr"
            />

            <x-nobatyar.auth-field
                label="رمز عبور"
                name="password"
                type="password"
                required
                autocomplete="current-password"
            />

            <div class="auth-form-row">
                <label class="flex items-center gap-3 text-sm text-gray-600">
                    <input type="checkbox" name="remember" @checked(old('remember')) class="size-4 rounded border-gray-300">
                    مرا به خاطر بسپار
                </label>
            </div>

            <div class="auth-submit">
                <button type="submit" class="w-full rounded-2xl bg-black py-4 text-base font-medium text-white" data-test="login-button">
                    ورود
                </button>
            </div>
        </form>

        <p class="auth-footer text-sm text-gray-500">
            حساب ندارید؟
            <a href="{{ route('register') }}" class="font-medium text-black" data-test="register-link" wire:navigate>ثبت‌نام</a>
        </p>
    </div>
</x-layouts::auth>