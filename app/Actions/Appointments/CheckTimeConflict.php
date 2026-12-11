<?php

namespace App\Actions\Appointments;

use App\Models\Appointment;
use Illuminate\Support\Carbon;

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
        $proposedStart = Carbon::parse($date . ' ' . $startTime);
        $proposedEnd = $proposedStart->copy()->addMinutes($duration);

        return Appointment::query()
            ->where('appointment_date', $date)
            ->when($excludeAppointmentId, function ($query) use ($excludeAppointmentId) {
                $query->where('id', '!=', $excludeAppointmentId);
            })
            ->where(function ($query) use ($proposedStart, $proposedEnd, $gapMinutes) {
                $query->whereRaw(
                    '? < TIME(end_time) + INTERVAL ? MINUTE AND ? > start_time',
                    [
                        $proposedStart->format('H:i:s'),
                        $gapMinutes,
                        $proposedEnd->format('H:i:s'),
                    ]
                );
            })
            ->exists();
    }
}
