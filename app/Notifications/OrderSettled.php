<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderSettled extends Notification
{
    use Queueable;

    public function __construct(public Order $order) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('E-Ticket Ready – '.$this->order->booking_code)
            ->greeting('Hello, '.$this->order->customer_name.'!')
            ->line('Your payment for booking '.$this->order->booking_code.' has been confirmed.')
            ->line('Total Paid: Rp'.number_format((float) $this->order->total_amount, 0, ',', '.'))
            ->action('View Your E-Ticket', route('orders.show', $this->order))
            ->line('We look forward to welcoming you to The Nice Park!');
    }
}
