<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $completedOrdersQuery = Order::query()->where('status', 'completed');

        $totalSalesCents = (int) $completedOrdersQuery->sum('amount_minor_units');
        $totalSales = $totalSalesCents / 100;

        $totalOrders = Order::query()->count();

        $averageOrderCents = $completedOrdersQuery->avg('amount_minor_units') ?? 0;
        $averageOrderValue = (float) $averageOrderCents / 100;

        return [
            Stat::make('Total Revenue', '$'.number_format($totalSales, 2))
                ->description('Total completed sales revenue')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Total Orders', number_format($totalOrders))
                ->description('Total bookstore orders')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),
            Stat::make('Average Order Value', '$'.number_format($averageOrderValue, 2))
                ->description('Average checkout cart value')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),
        ];
    }
}
