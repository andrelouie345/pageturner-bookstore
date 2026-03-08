<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Order $order;
    protected string $oldStatus;
    protected string $newStatus;

    public function __construct(Order $order, string $oldStatus, string $newStatus)
    {
        $this->order = $order;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $statusMessages = [
            'processing' => 'Your order is being prepared for shipment.',
            'shipped' => 'Great news! Your order has been shipped and is on its way to you.',
            'delivered' => 'Your order has been delivered! We hope you enjoy your books.',
            'cancelled' => 'Your order has been cancelled. If this was unintended, please contact support.',
        ];

        $orderView = route('orders.show', $this->order->id);
        $message = $statusMessages[$this->newStatus] ?? 'Your order status has been updated.';

        return (new MailMessage)
            ->subject('Order #' . $this->order->id . ' Status Update')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line($message)
            ->line('Order #: ' . $this->order->id)
            ->line('Status: ' . ucfirst($this->newStatus))
            ->action('View Order', $orderView)
            ->line('If you have any questions about your order, please contact us.')
            ->salutation('Best regards,<br>PageTurner Team');
    }
}
