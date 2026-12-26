<?php

namespace App\Services;

use App\Models\Setting;

/**
 * Application settings persistence and helpers.
 */
class SettingService
{
    /**
     * Get a setting value by key.
     *
     * @param  mixed  $default  Default when the key is missing.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $setting = Setting::query()->where('key', $key)->first();

        return $setting?->value ?? $default;
    }

    /**
     * Persist a setting value.
     */
    public function set(string $key, mixed $value): void
    {
        Setting::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    /**
     * Get the configured gap between appointments in minutes.
     */
    public function getGapMinutes(): int
    {
        return (int) $this->get('appointment_gap_minutes', 10);
    }

    /**
     * Get working hours configuration.
     *
     * @return array{start: string, end: string}
     */
    public function getWorkingHours(): array
    {
        return [
            'start' => $this->get('working_start_time', '09:00'),
            'end' => $this->get('working_end_time', '21:00'),
        ];
    }

    /**
     * Get all settings as key => value pairs.
     *
     * @return array<string, mixed>
     */
    public function all(): array
    {
        return Setting::query()
            ->pluck('value', 'key')
            ->toArray();
    }

    /**
     * Persist business scheduling settings.
     */
    public function updateBusinessSettings(int $appointmentGapMinutes, string $workingStartTime, string $workingEndTime): void
    {
        $this->set('appointment_gap_minutes', $appointmentGapMinutes);
        $this->set('working_start_time', $workingStartTime);
        $this->set('working_end_time', $workingEndTime);
    }
}
