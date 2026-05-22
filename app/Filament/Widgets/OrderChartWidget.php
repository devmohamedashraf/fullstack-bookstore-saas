<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;

class OrderChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Sales Performance (Last 6 Months)';

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        // Loop over the last 6 months chronologically to extract completed orders sum in USD
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();

            $monthSalesCents = (int) Order::query()
                ->where('status', 'completed')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->sum('amount_minor_units');

            $data[] = $monthSalesCents / 100;
            $labels[] = $month->format('M Y');
        }

        return [
            'datasets' => [
                [
                    'label' => 'Completed Sales Revenue ($)',
                    'data' => $data,
                    'borderColor' => '#6366f1', // Theme Primary Indigo
                    'backgroundColor' => 'rgba(99, 102, 241, 0.1)',
                    'fill' => 'start',
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
