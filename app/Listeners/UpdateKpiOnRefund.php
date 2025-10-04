<?php

namespace App\Listeners;

use App\Events\OrderRefunded;
use App\Services\KpiService;
use Illuminate\Support\Facades\Log;

class UpdateKpiOnRefund
{
    public function __construct(protected KpiService $kpi) {}

    public function handle(OrderRefunded $event): void
    {
        Log::info("Listener: Updating KPI for refund", [
            'order_id' => $event->orderId,
            'customer_id' => $event->customerId,
            'amount' => $event->amount,
        ]);

        $this->kpi->recordRefund($event->customerId, $event->amount);
    }
}
