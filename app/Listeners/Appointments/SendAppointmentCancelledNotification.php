<?php

namespace App\Listeners\Appointments;

use App\Events\Appointments\AppointmentCancelled;
use App\Notifications\Appointments\AppointmentCancelledNotification;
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
        $appointment = $event->appointment;
        if($appointment->customer){
            $appointment->customer->notify(new AppointmentCancelledNotification($appointment));
        }
    }
}
