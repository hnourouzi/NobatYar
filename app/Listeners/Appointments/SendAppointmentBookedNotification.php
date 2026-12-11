<?php

namespace App\Listeners\Appointments;

use App\Events\Appointments\AppointmentBooked;

/**
 * Send notifications after an appointment is booked.
 */
class SendAppointmentBookedNotification
{
    /**
     * Handle the event.
     */
    public function handle(AppointmentBooked $event): void
    {
        //
    }
}
