<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Book;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class TopSellingBooksWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Book::query()
                    ->withCount(['orderItems as sales_count'])
                    ->withSum('orderItems as total_revenue', 'price_at_purchase')
                    ->orderByDesc('sales_count')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('title')
                    ->label('Book Title')
                    ->searchable()
                    ->limit(40),
                TextColumn::make('author')
                    ->label('Author')
                    ->searchable(),
                TextColumn::make('sales_count')
                    ->label('Units Sold')
                    ->sortable()
                    ->alignEnd(),
                TextColumn::make('total_revenue')
                    ->label('Total Revenue')
                    ->money('USD')
                    ->sortable()
                    ->alignEnd(),
                TextColumn::make('price')
                    ->label('Price')
                    ->money('USD')
                    ->sortable()
                    ->alignEnd(),
            ]);
    }
}
