<?php

use App\Concerns\PasswordValidationRules;
use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

new class extends Component {
    use PasswordValidationRules;

    public string $password = '';

    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => $this->currentPasswordRules(),
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<flux:modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable class="max-w-lg">
    <form method="POST" wire:submit="deleteUser" class="space-y-6">
        <div>
            <flux:heading size="lg">حذف حساب کاربری</flux:heading>

            <flux:subheading>
                با حذف حساب، همه داده‌ها برای همیشه پاک می‌شوند. برای تأیید رمز عبور را وارد کنید.
            </flux:subheading>
        </div>

        <div>
            <label class="mb-1.5 block text-sm font-medium">رمز عبور</label>
            <input type="password" wire:model="password" class="w-full rounded-2xl border border-gray-200 px-4 py-3" required>
            @error('password')
                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-2">
            <flux:modal.close>
                <flux:button variant="filled">انصراف</flux:button>
            </flux:modal.close>

            <flux:button variant="danger" type="submit" data-test="confirm-delete-user-button">
                حذف حساب
            </flux:button>
        </div>
    </form>
</flux:modal>