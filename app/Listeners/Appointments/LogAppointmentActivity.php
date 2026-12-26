<?php

namespace App\Listeners\Appointments;

use App\Events\Appointments\AppointmentBooked;
use App\Events\Appointments\AppointmentCancelled;
use App\Events\Appointments\AppointmentCompleted;

/**
 * Log appointment lifecycle activity.
 */
class LogAppointmentActivity
{
    /**
     * Handle appointment lifecycle events.
     */
    public function handle(AppointmentBooked|AppointmentCancelled|AppointmentCompleted $event): void
    {
        //TODO: Log appointment activity
    }
}
