<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /**
     * Get the Persian display label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Pending => 'در انتظار',
            self::Confirmed => 'تأیید شده',
            self::Completed => 'تکمیل شده',
            self::Cancelled => 'لغو شده',
        };
    }
}
