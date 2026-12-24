<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrderStatusChart extends ChartWidget
{
    protected ?string $heading = 'Order Status Overview';

    protected function getData(): array
    {
        $statuses = [
            'Pending',
            'In Progress',
            'Completed',
            'Ready for Pickup',
            'Released',
        ];

        $counts = [];

        foreach ($statuses as $status) {
            $counts[] = Order::where('status', $status)->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Number of Orders',
                    'data' => $counts,
                ],
            ],
            'labels' => $statuses,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}