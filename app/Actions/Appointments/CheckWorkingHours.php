<?php

namespace App\Actions\Appointments;

use App\Services\SettingService;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class CheckWorkingHours
{

    public function __construct(
        private readonly SettingService $settingService
    ){}

    public function handle(string $startTime, int $duration, string $date)
    {
        $workingHours = $this->settingService->getWorkingHours();
        $appointmentStart = Carbon::parse($date.' '.$startTime);
        $appointmentEnd = $appointmentStart->copy()->addMinutes($duration);
        $workingStart = Carbon::parse($date.' '.$workingHours['start']);
        $isWithinWorkingHours =
            $appointmentStart->greaterThanOrEqualTo($workingStart)
            && $appointmentEnd->lessThanOrEqualTo($workingHours['end']);

        if (!$isWithinWorkingHours) {
            throw ValidationException::withMessages([
                'startTime' => 'The start time is not within the working hours.',
            ]);
        }
    }
}
