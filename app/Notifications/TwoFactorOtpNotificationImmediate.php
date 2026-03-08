<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TwoFactorOtpNotificationImmediate extends Notification
{
    protected string $otp;

    public function __construct(string $otp)
    {
        $this->otp = $otp;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your PageTurner 2FA Code')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your two-factor authentication code is:')
            ->line('')
            ->line('**' . $this->otp . '**')
            ->line('')
            ->line('This code will expire in 10 minutes.')
            ->line('If you did not request this code, please ignore this email.')
            ->salutation('Best regards,<br>PageTurner Team');
    }
}
