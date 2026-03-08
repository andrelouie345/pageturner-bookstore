<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPlacedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $orderView = route('orders.show', $this->order->id);

        return (new MailMessage)
            ->subject('Order Confirmation - Order #' . $this->order->id)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Thank you for your purchase at PageTurner Bookstore!')
            ->line('Your order #' . $this->order->id . ' has been received and is being processed.')
            ->line('Order Total: $' . number_format($this->order->total_amount, 2))
            ->line('Items Ordered: ' . $this->order->items->count())
            ->action('View Order Details', $orderView)
            ->line('You will receive further updates about your order at this email address.')
            ->line('If you have any questions, please contact our support team.')
            ->salutation('Best regards,<br>PageTurner Team');
    }
}
