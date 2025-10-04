<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class PaymentService
{
    /**
     * Simulate charging a customer
     */
    public function charge(int $orderId, float $amount): bool
    {
        try {
            Log::info("PaymentService: Charging order", [
                'order_id' => $orderId,
                'amount' => $amount
            ]);

            // Simulated payment success/failure (80% success rate)
            $success = rand(1, 100) <= 80;

            if ($success) {
                Log::info("PaymentService: Payment successful", [
                    'order_id' => $orderId,
                    'amount' => $amount
                ]);
            } else {
                Log::warning("PaymentService: Payment failed", [
                    'order_id' => $orderId,
                    'amount' => $amount
                ]);
            }

            return $success;
        } catch (\Throwable $e) {
            Log::error("PaymentService: Exception during payment", [
                'order_id' => $orderId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Handle refunds
     */
    public function refund(int $orderId, float $amount): bool
    {
        try {
            Log::info("PaymentService: Processing refund", [
                'order_id' => $orderId,
                'amount' => $amount
            ]);

            // Always succeed for demo purposes
            Log::info("PaymentService: Refund successful", [
                'order_id' => $orderId,
                'amount' => $amount
            ]);

            return true;
        } catch (\Throwable $e) {
            Log::error("PaymentService: Refund failed", [
                'order_id' => $orderId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}
