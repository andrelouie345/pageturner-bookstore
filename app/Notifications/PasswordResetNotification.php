<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class PasswordResetNotification extends ResetPassword
{
    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('PageTurner Password Reset Request')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Click the button below to reset your password.')
            ->action('Reset Password', url(config('app.url') . route('password.reset', $this->token, false)))
            ->line('This password reset link will expire in ' . config('auth.passwords.' . config('auth.defaults.passwords') . '.expire') . ' minutes.')
            ->line('If you did not request a password reset, no further action is required.')
            ->salutation('Best regards,<br>PageTurner Team');
    }
}
