<?php

namespace App\Filament\Resources\Payments\Schemas;

use App\Models\Payment;
use App\Models\Order;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('reference_number')
                    ->label('Reference Number')
                    ->default(fn (): string => 'PAY-' . str_pad((Payment::max('id') ?? 0) + 1, 3, '0', STR_PAD_LEFT))
                    ->readOnly()
                    ->required()
                    ->unique(ignoreRecord: true),

                Select::make('order_id')
                    ->label('Order Number')
                    ->relationship('order', 'order_number')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->afterStateUpdated(function ($state, callable $set) {
                        $order = Order::find($state);
                        $set('customer_id', $order?->customer_id);
                    })
                    ->required(),

                Select::make('customer_id')
                    ->label('Customer')
                    ->relationship('customer', 'name')
                    ->disabled()
                    ->dehydrated()
                    ->required(),

                Placeholder::make('order_total')
                    ->label('Total Order Amount')
                    ->content(function (callable $get): string {
                        $order = Order::find($get('order_id'));

                        return $order
                            ? '₱' . number_format($order->total_amount, 2)
                            : 'Select an order first';
                    }),

                Placeholder::make('amount_paid')
                    ->label('Amount Already Paid')
                    ->content(function (callable $get): string {
                        $paid = Payment::where('order_id', $get('order_id'))
                            ->whereIn('status', ['Paid', 'Partial'])
                            ->sum('amount');

                        return '₱' . number_format($paid, 2);
                    }),

                Placeholder::make('remaining_balance')
                    ->label('Remaining Balance')
                    ->content(function (callable $get): string {
                        $order = Order::find($get('order_id'));

                        if (! $order) {
                            return 'Select an order first';
                        }

                        $paid = Payment::where('order_id', $order->id)
                            ->whereIn('status', ['Paid', 'Partial'])
                            ->sum('amount');

                        $balance = $order->total_amount - $paid;

                        return '₱' . number_format(max(0, $balance), 2);
                    }),

                DatePicker::make('payment_date')
                    ->label('Payment Date')
                    ->required(),

                TextInput::make('amount')
    ->label('Amount (₱)')
    ->numeric()
    ->prefix('₱')
    ->minValue(0.01)
    ->maxValue(function (callable $get): float {
        $order = Order::find($get('order_id'));

        if (! $order) {
            return 999999999;
        }

        $paid = Payment::where('order_id', $order->id)
            ->whereIn('status', ['Paid', 'Partial'])
            ->sum('amount');

        return max(0, $order->total_amount - $paid);
    })
    ->required(),

                Select::make('payment_method')
                    ->label('Payment Method')
                    ->options([
                        'Cash' => 'Cash',
                        'GCash' => 'GCash',
                        'Bank Transfer' => 'Bank Transfer',
                    ])
                    ->required(),

                Select::make('status')
                    ->label('Payment Status')
                    ->options([
                        'Paid' => 'Paid',
                        'Partial' => 'Partial',
                        'Pending' => 'Pending',
                    ])
                    ->default('Paid')
                    ->required(),
            ]);
    }
}