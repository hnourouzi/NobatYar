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
        $workingEnd = Carbon::parse($date.' '.$workingHours['end']);

        $isWithinWorkingHours =
            $appointmentStart->greaterThanOrEqualTo($workingStart)
            && $appointmentEnd->lessThanOrEqualTo($workingEnd);

        if (!$isWithinWorkingHours) {
            throw ValidationException::withMessages([
                'start_time' => 'The start time is not within the working hours.',
            ]);
        }
    }
}
