<?php

use Livewire\Component;

new class extends Component {}; ?>

<div class="mt-10 border-t border-gray-100 pt-8">
    <h4 class="font-semibold text-gray-900">حذف حساب</h4>
    <p class="mt-1 text-sm text-gray-500">حساب و تمام داده‌های مرتبط برای همیشه حذف می‌شوند.</p>

    <flux:modal.trigger name="confirm-user-deletion" class="mt-4 inline-block">
        <button type="button" class="rounded-2xl bg-red-500 px-5 py-3 text-sm font-medium text-white" data-test="delete-user-button">
            حذف حساب
        </button>
    </flux:modal.trigger>

    <livewire:pages::settings.delete-user-modal />
</div>