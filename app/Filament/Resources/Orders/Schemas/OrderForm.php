<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Product;
use Filament\Schemas\Schema;
use Illuminate\Support\Number;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Group;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([
            Group::make()->schema([
                Section::make(heading: 'Order Information')->schema([
                    Select::make('user_id')
                        ->label('Customer')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->relationship('user', 'name'),
                    Select::make('payment_method')
                        ->options([
                            'stripe' => 'Stripe',
                            'cod' => 'Cash on Delivery'
                        ])
                        ->required()
                        ->searchable(),
                    Select::make('payment_status')
                        ->options([
                            'pending' => 'Pending',
                            'paid' => 'Paid',
                            'failed' => 'Failed',
                        ])
                        ->default('pending')
                        ->required()
                        ->searchable(),
                    ToggleButtons::make('status')
                        ->options([
                            'new' => 'New',
                            'processing' => 'Processing',
                            'shipped' => 'Shipped',
                            'delivered' => 'Delivered',
                            'cancelled' => 'Cancelled',
                        ])
                        ->colors([
                            'new' => 'info',
                            'processing' => 'warning',
                            'shipped' => 'success',
                            'delivered' => 'success',
                            'cancelled' => 'danger',
                        ])
                        ->icons([
                            'new' => 'heroicon-m-sparkles',
                            'processing' => 'heroicon-m-arrow-path',
                            'shipped' => 'heroicon-m-truck',
                            'delivered' => 'heroicon-m-check-badge',
                            'cancelled' => 'heroicon-m-x-circle',
                        ])
                        ->inline()
                        ->default('new'),
                    Select::make('currency')
                        ->options([
                            'usd' => 'USD',
                            'eur' => 'EUR',
                            'inr' => 'INR',
                            'gbp' => 'GBP',
                        ])
                        ->required()
                        ->default('usd'),
                    Select::make(name: 'shipping_method')
                        ->options([
                            'fedex' => 'FedEx',
                            'ups' => 'UPS',
                            'dhl' => 'DHL',
                            'usps' => 'USPS',
                        ]),
                    Textarea::make('notes')
                        ->columnSpanFull(),
                ])->columns(2),

                Section::make(heading: 'Order Items')->schema([
                    Repeater::make('items')
                        ->relationship()
                        ->schema([
                            Select::make('product_id')
                                ->relationship('product', 'name')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->distinct()
                                ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                ->columnSpan(4)
                                ->reactive()
                                ->afterStateUpdated(fn($state, Set $set) => $set(
                                    'unit_amount',
                                    Product::find($state)?->price ?? 0
                                ))
                                ->afterStateUpdated(fn($state, Set $set) => $set(
                                    'total_amount',
                                    Product::find($state)?->price ?? 0
                                )),
                            TextInput::make('quantity')
                                ->numeric()
                                ->required()
                                ->default(1)
                                ->minValue(1)
                                ->columnSpan(2)
                                ->reactive()
                                ->afterStateUpdated(fn($state, Set $set, Get $get) => $set(
                                    'total_amount',
                                    $state * $get('unit_amount')
                                )),
                            TextInput::make('unit_amount')
                                ->numeric()
                                ->required()
                                ->disabled()
                                ->dehydrated()
                                ->columnSpan(3),
                            TextInput::make('total_amount')
                                ->numeric()
                                ->required()
                                ->dehydrated()
                                ->columnSpan(3),

                        ])->columns(12),
                    Placeholder::make('grand_total_placeholder')
                        ->label('Grand Total')
                        ->content(function (Get $get, Set $set) {
                            $total = 0;
                            if (!$repeaters = $get('items'))
                                return $total;
                            foreach ($repeaters as $key => $repeater)
                                $total += $get("items.{$key}.total_amount");
                            $set('grand_total', $total);
                            return Number::currency($total, 'USD');
                        }),
                    Hidden::make('grand_total')
                        ->default(0),
                ])

            ])->columnSpanFull(),

        ])->columns(3);
    }
}
