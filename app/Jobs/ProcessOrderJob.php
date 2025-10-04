<?php

namespace App\Jobs;

use App\Services\StockService;
use App\Services\PaymentService;
use App\Services\KpiService;
//use App\Events\OrderFinalized;
use App\Events\OrderPaymentFailed;
use Illuminate\Support\Facades\Log;

class ProcessOrderJob extends Job
{
    public function __construct(public array $record) {}

    public function handle(StockService $stock, PaymentService $payment, KpiService $kpi)
    {
        // Use CSV headers: order_id, customer_id, total, items
        $orderId    = $this->record['order_id'] ?? null;
        $customerId = $this->record['customer_id'] ?? null;
        $amount     = $this->record['total'] ?? 0;
        $items      = $this->record['items'] ?? [];

        Log::info("ProcessOrderJob: Starting", [
            'orderId' => $orderId,
            'customerId' => $customerId,
            'amount' => $amount,
            'items' => $items
        ]);

        try {
            // Reserve stock
            if (!$stock->reserve($orderId, $items)) {
                Log::warning("ProcessOrderJob: Stock reservation failed", ['orderId' => $orderId]);
                event(new OrderPaymentFailed($orderId, $customerId, $amount));
                return;
            }

            // Process payment
            $paid = $payment->charge($orderId, $amount);

            if ($paid) {
                Log::info("ProcessOrderJob: Payment succeeded", ['orderId' => $orderId]);

                // Record KPIs
                Log::info("ProcessOrderJob: Recording KPI update", [
                    'orderId' => $orderId,
                    'customerId' => $customerId,
                    'amount' => $amount
                ]);
                $kpi->recordOrder($customerId, $amount);

                event(new OrderFinalized($orderId, $customerId, $amount));
            } else {
                Log::warning("ProcessOrderJob: Payment failed", ['orderId' => $orderId]);
                $stock->release($orderId);
                event(new OrderPaymentFailed($orderId, $customerId, $amount));
            }
        } catch (\Throwable $e) {
            Log::error("ProcessOrderJob: Unexpected error", [
                'orderId' => $orderId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $stock->release($orderId);
            event(new OrderPaymentFailed($orderId, $customerId, $amount));
        }
    }
}
