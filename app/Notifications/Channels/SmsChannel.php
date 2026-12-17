<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;

class SmsChannel
{
    /**
     * Send the given notification.
     */
    public function send(object $notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toSms')) {
            return;
        }

        $message = $notification->toSms($notifiable);
        $phone = $notifiable->phone ?? null;

        if (! $phone || ! $message) {
            return;
        }

        $this->sendSms($phone, $message);
    }

    /**
     * Send SMS via the configured provider.
     */
    protected function sendSms(string $phone, string $message): void
    {
        // example:
        // Http::post('https://api.yoursmsprovider.com/send', [
        //     'receptor' => $phone,
        //     'message'  => $message,
        //     'api_key'  => config('services.sms.api_key'),
        // ]);

        logger()->info('SMS Sent', [
            'phone' => $phone,
            'message' => $message,
        ]);
    }
}