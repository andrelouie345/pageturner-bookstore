<?php

namespace App\Notifications;

use App\Models\Review;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReviewSubmittedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Review $review;
    protected bool $isAdmin;

    public function __construct(Review $review, bool $isAdmin = false)
    {
        $this->review = $review;
        $this->isAdmin = $isAdmin;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        if ($this->isAdmin) {
            return $this->adminMail($notifiable);
        }

        return $this->customerMail($notifiable);
    }

    protected function customerMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Review Confirmation - ' . $this->review->book->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Thank you for sharing your review of "' . $this->review->book->title . '" with PageTurner!')
            ->line('Your review has been submitted and will be visible to other readers shortly.')
            ->line('Rating: ' . str_repeat('★', $this->review->rating) . str_repeat('☆', 5 - $this->review->rating))
            ->line('Thank you for helping other book lovers find great reads!')
            ->salutation('Best regards,<br>PageTurner Team');
    }

    protected function adminMail($notifiable)
    {
        $bookView = route('books.show', $this->review->book->id);

        return (new MailMessage)
            ->subject('New Review Submitted - ' . $this->review->book->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('A new review has been submitted on PageTurner.')
            ->line('Book: ' . $this->review->book->title)
            ->line('Reviewer: ' . $this->review->user->name)
            ->line('Rating: ' . $this->review->rating . '/5')
            ->line('Review: ' . substr($this->review->comment, 0, 100) . '...')
            ->action('View Book & Review', $bookView)
            ->line('Log in to your admin dashboard to approve or manage reviews.')
            ->salutation('Best regards,<br>PageTurner Team');
    }
}
