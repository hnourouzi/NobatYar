<?php

namespace App\Listeners\Appointments;

use App\Events\Appointments\AppointmentCancelled;

/**
 * Send notifications after an appointment is cancelled.
 */
class SendAppointmentCancelledNotification
{
    /**
     * Handle the event.
     */
    public function handle(AppointmentCancelled $event): void
    {
        //
    }
}
