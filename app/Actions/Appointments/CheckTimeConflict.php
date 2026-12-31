<?php

namespace App\Actions\Appointments;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Illuminate\Support\Carbon;

/**
 * Determine whether a proposed appointment slot conflicts with existing bookings.
 */
class CheckTimeConflict
{
    /**
     * Check whether the proposed time range overlaps an active appointment,
     * including the configured gap on both sides.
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
        $proposedStart = Carbon::parse($date.' '.$startTime);
        $proposedEnd = $proposedStart->copy()->addMinutes($duration);

        $existingAppointments = Appointment::query()
            ->whereDate('appointment_date', $date)
            ->where('status', '!=', AppointmentStatus::Cancelled->value)
            ->when($excludeAppointmentId, function ($query) use ($excludeAppointmentId): void {
                $query->where('id', '!=', $excludeAppointmentId);
            })
            ->get(['start_time', 'end_time']);

        foreach ($existingAppointments as $appointment) {
            $existingStartWithGap = Carbon::parse($date.' '.$appointment->start_time)
                ->subMinutes($gapMinutes);

            $existingEndWithGap = Carbon::parse($date.' '.$appointment->end_time)
                ->addMinutes($gapMinutes);

            if (
                $proposedStart->lt($existingEndWithGap)
                && $proposedEnd->gt($existingStartWithGap)
            ) {
                return true;
            }
        }

        return false;
    }
}
