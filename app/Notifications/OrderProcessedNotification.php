<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\DB;

class OrderProcessedNotification extends Notification
{
    use Queueable;

    public function __construct(public $order) {}

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Order Processed')
            ->line("Order #{$this->order->id} processed.")
            ->line("Status: {$this->order->status}, Total: {$this->order->total}");
    }

    public function toDatabase($notifiable)
    {
        DB::table('notifications_history')->insert([
            'order_id' => $this->order->id,
            'customer_id' => $this->order->customer_id,
            'status' => $this->order->status,
            'total' => $this->order->total,
            'created_at' => now(),
        ]);
        return [];
    }
}
