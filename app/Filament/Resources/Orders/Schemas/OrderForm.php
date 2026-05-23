<?php

declare(strict_types=1);

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('Customer')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('total')
                    ->label('Total Amount')
                    ->disabled()
                    ->dehydrated(false)
                    ->prefix('$')
                    ->placeholder('0.00'),

                Select::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'failed' => 'Failed',
                    ])
                    ->required()
                    ->default('pending'),

                TextInput::make('stripe_checkout_session_id')
                    ->label('Stripe Checkout Session ID')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('N/A')
                    ->helperText('Assigned automatically during checkout callbacks.'),

                TextInput::make('stripe_payment_intent_id')
                    ->label('Stripe Payment Intent ID')
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('N/A')
                    ->helperText('Assigned automatically upon successful payment captures.'),

                Repeater::make('items')
                    ->relationship('items')
                    ->schema([
                        Select::make('book_id')
                            ->label('Book')
                            ->relationship('book', 'title')
                            ->required()
                            ->searchable()
                            ->preload(),

                        TextInput::make('price_at_purchase')
                            ->label('Price')
                            ->required()
                            ->numeric()
                            ->prefix('$')
                            ->placeholder('9.99'),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->defaultItems(1),
            ]);
    }
}
