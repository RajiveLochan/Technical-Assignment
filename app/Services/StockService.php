<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class StockService
{
    protected array $reserved = [];

    /**
     * Reserve stock for an order
     */
    public function reserve(int $orderId, array $items): bool
    {
        try {
            Log::info("StockService: Reserving stock", [
                'order_id' => $orderId,
                'items' => $items
            ]);

            // Here you’d normally check DB/warehouse for stock
            foreach ($items as $item) {
                if (($item['quantity'] ?? 0) <= 0) {
                    Log::warning("StockService: Invalid quantity", [
                        'order_id' => $orderId,
                        'item' => $item
                    ]);
                    return false;
                }
            }

            $this->reserved[$orderId] = $items;

            Log::info("StockService: Stock reserved successfully", [
                'order_id' => $orderId
            ]);
            return true;
        } catch (\Throwable $e) {
            Log::error("StockService: Failed to reserve stock", [
                'order_id' => $orderId,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Release stock if order fails
     */
    public function release(int $orderId): void
    {
        try {
            if (!isset($this->reserved[$orderId])) {
                Log::warning("StockService: No stock to release", [
                    'order_id' => $orderId
                ]);
                return;
            }

            unset($this->reserved[$orderId]);

            Log::info("StockService: Stock released", [
                'order_id' => $orderId
            ]);
        } catch (\Throwable $e) {
            Log::error("StockService: Failed to release stock", [
                'order_id' => $orderId,
                'error' => $e->getMessage()
            ]);
        }
    }
}
