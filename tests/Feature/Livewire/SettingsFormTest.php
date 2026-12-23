<?php

use App\Livewire\Settings\SettingsForm;
use App\Models\Setting;
use App\Models\User;
use Livewire\Livewire;

it('saves business scheduling settings', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(SettingsForm::class)
        ->set('appointment_gap_minutes', 15)
        ->set('working_start_time', '10:00')
        ->set('working_end_time', '20:00')
        ->call('save')
        ->assertHasNoErrors();

    expect(Setting::query()->where('key', 'appointment_gap_minutes')->value('value'))->toBe('15')
        ->and(Setting::query()->where('key', 'working_start_time')->value('value'))->toBe('10:00')
        ->and(Setting::query()->where('key', 'working_end_time')->value('value'))->toBe('20:00');
});
