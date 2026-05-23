<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\OrderItem;
use Filament\Widgets\StatsOverviewWidget as BaseStatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseStatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalSales = (float) OrderItem::whereHas('order', function ($query) {
            $query->where('status', 'completed');
        })->sum('price_at_purchase');

        $totalOrders = Order::query()->count();

        $completedOrdersCount = Order::query()->where('status', 'completed')->count();
        $averageOrderValue = $completedOrdersCount > 0 ? ($totalSales / $completedOrdersCount) : 0.00;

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
