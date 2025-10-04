<?php

namespace App\Listeners;

use App\Events\OrderFinalized;
use App\Events\OrderPaymentFailed;
use App\Models\NotificationsHistory;
use App\Notifications\OrderProcessedNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class SendOrderNotification
{
    public function handle($event): void
    {
        $order = $event->order ?? $event->refund?->order;

        if (!$order) {
            Log::warning("SendOrderNotification: No order found in event", ['event' => get_class($event)]);
            return;
        }

        Log::info("Sending notification for order", ['order_id' => $order->id]);

        $notification = new OrderProcessedNotification($order);

        Notification::route('mail', $order->customer->email)
            ->notify($notification);

        NotificationsHistory::create([
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'status' => $order->status,
            'total' => $order->total,
            'channel' => 'email',
        ]);
    }
}
