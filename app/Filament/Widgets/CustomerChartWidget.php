<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;

class CustomerChartWidget extends ChartWidget
{
    protected ?string $heading = 'New Customers (Last 6 Months)';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = [];
        $labels = [];

        // Loop over the last 6 months chronologically to count monthly registrations
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();

            $monthUsersCount = User::query()
                ->where('is_admin', false)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();

            $data[] = $monthUsersCount;
            $labels[] = $month->format('M Y');
        }

        return [
            'datasets' => [
                [
                    'label' => 'New Customer Registrations',
                    'data' => $data,
                    'borderColor' => '#10b981', // Theme Success Emerald
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill' => 'start',
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
