<?php

use App\Concerns\ProfileValidationRules;
use App\Support\PhoneNumber;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new
#[Layout('layouts.nobatyar')]
#[Title('پروفایل')]
class extends Component {
    use ProfileValidationRules;

    public string $name = '';

    public string $phone = '';

    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->phone = Auth::user()->phone;
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $this->phone = PhoneNumber::normalize($this->phone);

        $validated = $this->validate($this->profileRules($user->id));

        $user->fill($validated);
        $user->save();

        Flux::toast(variant: 'success', text: 'پروفایل به‌روزرسانی شد.');
    }
}; ?>

<div>
    <x-nobatyar.account-settings heading="پروفایل" subheading="به‌روزرسانی نام و شماره تلفن">
        <form wire:submit="updateProfileInformation" class="space-y-5">
            <div>
                <label for="profile-name" class="mb-1.5 block text-sm font-medium">نام</label>
                <input
                    id="profile-name"
                    type="text"
                    wire:model="name"
                    required
                    autofocus
                    autocomplete="name"
                    class="w-full rounded-2xl border border-gray-200 px-4 py-3"
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="profile-phone" class="mb-1.5 block text-sm font-medium">شماره تلفن</label>
                <input
                    id="profile-phone"
                    type="tel"
                    wire:model="phone"
                    required
                    autocomplete="tel"
                    dir="ltr"
                    class="w-full rounded-2xl border border-gray-200 px-4 py-3"
                >
                @error('phone')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full max-w-xs rounded-2xl bg-black py-3.5 text-sm font-medium text-white" data-test="update-profile-button">
                ذخیره
            </button>
        </form>

        <livewire:pages::settings.delete-user-form />
    </x-nobatyar.account-settings>
</div>