<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BackupSummaryNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected array $summary;

    public function __construct(array $summary)
    {
        $this->summary = $summary;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject('Weekly Backup Summary')
            ->line('Weekly backup summary for PageTurner is available.')
            ->line('Total backup runs: ' . $this->summary['total'])
            ->line('Successful backups: ' . $this->summary['success'])
            ->line('Failed backups: ' . $this->summary['failed']);

        if (! empty($this->summary['failed_details'])) {
            $mail->line('Recent failures:')->line($this->summary['failed_details']);
        }

        return $mail;
    }
}
