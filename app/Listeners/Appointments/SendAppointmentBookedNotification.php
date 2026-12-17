<?php

namespace App\Listeners\Appointments;

use App\Events\Appointments\AppointmentBooked;
use App\Notifications\Appointments\AppointmentBookedNotification;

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
        $appointment = $event->appointment;
        if($appointment->customer){
            $appointment->customer->notify(new AppointmentBookedNotification($appointment));
        }
    }
}
