<?php

namespace App\Notifications\Appointments;

use App\Models\Appointment;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Notify that an appointment was booked.
 */
class AppointmentBookedNotification extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Appointment $appointment,
    ) {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return ['sms'];
    }

    /**
     * Get the array representation of the notification for the database channel.
     *
     * @param  mixed  $notifiable
     * @return array<string, mixed>
     */
    public function toDatabase($notifiable): array
    {
        //
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     */
    public function toMail($notifiable): MailMessage
    {
        //
    }
    public function toSms(object $notifiable): string
    {
        $appointment = $this->appointment;
        $services = $appointment->services->pluck('title')->join('، ');

        return "نوبت‌یار\n"
            . "سلام {$notifiable->name}\n"
            . "نوبت شما ثبت شد.\n"
            . "تاریخ: {$appointment->appointment_date}\n"
            . "ساعت: {$appointment->start_time}\n"
            . "خدمات: {$services}\n"
            . "مبلغ: " . number_format($appointment->total_price) . " تومان";
    }
}
