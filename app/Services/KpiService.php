<?php

namespace App\Services;

use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;

class KpiService
{
    /**
     * Record a successful order into KPIs
     */
    public function recordOrder(int $customerId, float $amount): void
    {
        try {
            Log::info("KPI Service → recording order", [
                'customer_id' => $customerId,
                'amount' => $amount
            ]);

            // Total revenue (increment by float)
            Redis::incrbyfloat('kpi:revenue', $amount);

            // Order count (increment by 1)
            Redis::incr('kpi:order_count');

            // Fetch updated values
            $revenue = (float) Redis::get('kpi:revenue');
            $count   = (int) Redis::get('kpi:order_count');

            // Calculate Average Order Value
            $aov = $count > 0 ? $revenue / $count : 0;
            Redis::set('kpi:aov', $aov);

            // Leaderboard: customer total spend
            Redis::zincrby('kpi:leaderboard', $amount, "customer:{$customerId}");

            Log::info("KPI Service → order recorded successfully", [
                'revenue'      => $revenue,
                'order_count'  => $count,
                'aov'          => $aov,
                'leaderboard'  => "customer:{$customerId}"
            ]);
        } catch (\Throwable $e) {
            Log::error("KPI Service → failed to record order", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Record a refund and update KPIs
     */
    public function recordRefund(int $customerId, float $amount): void
    {
        try {
            Log::info("KPI Service → recording refund", [
                'customer_id' => $customerId,
                'amount' => $amount
            ]);

            // Subtract from revenue
            Redis::incrbyfloat('kpi:revenue', -$amount);

            // Fetch current values
            $revenue = (float) Redis::get('kpi:revenue');
            $count   = (int) Redis::get('kpi:order_count');

            // Recalculate AOV (count stays the same)
            $aov = $count > 0 ? $revenue / $count : 0;
            Redis::set('kpi:aov', $aov);

            // Adjust leaderboard
            Redis::zincrby('kpi:leaderboard', -$amount, "customer:{$customerId}");

            Log::info("KPI Service → refund recorded successfully", [
                'revenue' => $revenue,
                'order_count' => $count,
                'aov' => $aov,
                'leaderboard' => "customer:{$customerId}"
            ]);
        } catch (\Throwable $e) {
            Log::error("KPI Service → failed to record refund", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
