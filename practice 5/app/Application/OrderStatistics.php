<?php

namespace App\Application;

final class OrderStatistics
{
    public function summarize(array $orders): array
    {
        $months = [];
        for ($month = 1; $month <= 6; $month++) {
            $months[sprintf('2026-%02d', $month)] = ['orders' => 0, 'amount' => 0];
        }
        $delivery = ['courier' => 0, 'pickup' => 0, 'post' => 0];

        foreach ($orders as $order) {
            $month = substr($order['orderedAt'], 0, 7);
            $months[$month]['orders']++;
            $months[$month]['amount'] += $order['amount'];
            $delivery[$order['delivery']]++;
        }
        $orderCount = count($orders);
        $revenue = array_sum(array_column($months, 'amount'));
        return compact('months', 'delivery', 'orderCount', 'revenue');
    }
}
