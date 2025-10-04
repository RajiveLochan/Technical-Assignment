<?php

namespace App\Jobs;

use App\Models\Refund;
use App\Services\KpiService;
use App\Events\OrderRefunded;
use Illuminate\Support\Facades\Log;

class ProcessRefundJob extends Job
{
    public function __construct(public Refund $refund) {}

    public function handle(KpiService $kpi)
    {
        $this->log("Processing refund", [
            'refund_id' => $this->refund->id,
            'order_id' => $this->refund->order_id,
            'amount' => $this->refund->amount,
        ]);

        try {
            if ($this->refund->status === 'completed') {
                $this->log("Refund already processed", ['refund_id' => $this->refund->id]);
                return;
            }

            $this->refund->status = 'completed';
            $this->refund->save();

            // Update KPIs
            $kpi->recordRefund($this->refund->order->customer_id, $this->refund->amount);

            event(new OrderRefunded(
                $this->refund->order_id,
                $this->refund->order->customer_id,
                $this->refund->amount
            ));

            $this->log("Refund processed successfully", ['refund_id' => $this->refund->id]);
        } catch (\Throwable $e) {
            $this->log("Refund processing failed", [
                'refund_id' => $this->refund->id,
                'error' => $e->getMessage()
            ]);
        }
    }
}
