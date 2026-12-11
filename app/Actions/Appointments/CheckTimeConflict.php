<?php

namespace App\Actions\Appointments;

/**
 * Determine whether a proposed appointment slot conflicts with existing bookings.
 */
class CheckTimeConflict
{
    /**
     * Check if the given date and time range overlaps another appointment (including gap).
     *
     * @param  string  $date  Appointment date (Y-m-d).
     * @param  string  $startTime  Start time (H:i or H:i:s).
     * @param  int  $duration  Total duration in minutes.
     * @param  int  $gapMinutes  Minimum gap between appointments in minutes.
     * @param  int|null  $excludeAppointmentId  Appointment ID to exclude from the check (updates).
     */
    public function handle(
        string $date,
        string $startTime,
        int $duration,
        int $gapMinutes,
        ?int $excludeAppointmentId = null,
    ): bool {
        //
    }
}
