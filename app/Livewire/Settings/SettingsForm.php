<?php

namespace App\Livewire\Settings;

use App\Concerns\ValidatesWithFormRequest;
use App\Http\Requests\Settings\SettingsRequest;
use App\Services\SettingService;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.nobatyar')]
#[Title('تنظیمات کسب‌وکار')]
class SettingsForm extends Component
{
    use ValidatesWithFormRequest;

    public int $appointment_gap_minutes = 10;

    public string $working_start_time = '09:00';

    public string $working_end_time = '21:00';

    public function mount(SettingService $settingService): void
    {
        $hours = $settingService->getWorkingHours();

        $this->appointment_gap_minutes = $settingService->getGapMinutes();
        $this->working_start_time = $hours['start'];
        $this->working_end_time = $hours['end'];
    }

    public function save(SettingService $settingService): void
    {
        $validated = $this->validateWithFormRequest(SettingsRequest::class);

        $settingService->updateBusinessSettings(
            appointmentGapMinutes: $validated['appointment_gap_minutes'],
            workingStartTime: $validated['working_start_time'],
            workingEndTime: $validated['working_end_time'],
        );

        Flux::toast(variant: 'success', text: 'تنظیمات ذخیره شد.');
    }

    public function render(): View
    {
        return view('livewire.settings.settings-form');
    }
}
