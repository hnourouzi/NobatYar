<?php

use App\Concerns\PasswordValidationRules;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.nobatyar')]
#[Title('امنیت')]
class extends Component {
    use PasswordValidationRules;

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => $this->currentPasswordRules(),
                'password' => $this->passwordRules(),
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => $validated['password'],
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        Flux::toast(variant: 'success', text: 'رمز عبور به‌روزرسانی شد.');
    }
}; ?>

<div>
    <x-nobatyar.account-settings
        heading="امنیت"
        subheading="تغییر رمز عبور حساب"
    >
        <form method="POST" wire:submit="updatePassword" class="space-y-5">
            <p class="text-sm text-gray-500">
                از رمز قوی و یکتا استفاده کنید.
            </p>

            <div>
                <label for="current_password" class="mb-1.5 block text-sm font-medium">رمز عبور فعلی</label>
                <input
                    id="current_password"
                    type="password"
                    wire:model="current_password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-2xl border border-gray-200 px-4 py-3"
                >
                @error('current_password')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-medium">رمز عبور جدید</label>
                <input
                    id="password"
                    type="password"
                    wire:model="password"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-2xl border border-gray-200 px-4 py-3"
                >
                @error('password')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-sm font-medium">تکرار رمز عبور جدید</label>
                <input
                    id="password_confirmation"
                    type="password"
                    wire:model="password_confirmation"
                    required
                    autocomplete="new-password"
                    class="w-full rounded-2xl border border-gray-200 px-4 py-3"
                >
                @error('password_confirmation')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full max-w-xs rounded-2xl bg-black py-3.5 text-sm font-medium text-white" data-test="update-password-button">
                ذخیره رمز
            </button>
        </form>
    </x-nobatyar.account-settings>
</div>