<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('order_number')
                    ->label('Order Number')
                    ->default(fn (): string => 'ORD-' . str_pad((Order::max('id') ?? 0) + 1, 3, '0', STR_PAD_LEFT))
                    ->readOnly()
                    ->required()
                    ->unique(ignoreRecord: true),

                Select::make('customer_id')
                    ->label('Customer')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                DatePicker::make('order_date')
                    ->label('Order Date')
                    ->required(),

                DatePicker::make('due_date')
                    ->label('Due Date')
                    ->nullable(),

                Textarea::make('description')
                    ->label('Order Description')
                    ->rows(3)
                    ->nullable(),

                TextInput::make('quantity')
                    ->label('Quantity')
                    ->numeric()
                    ->minValue(1)
                    ->required(),

                TextInput::make('total_amount')
                    ->label('Total Order Amount (₱)')
                    ->numeric()
                    ->prefix('₱')
                    ->minValue(0)
                    ->required(),

                Select::make('status')
                    ->label('Order Status')
                    ->options([
                        'Pending' => 'Pending',
                        'In Progress' => 'In Progress',
                        'Completed' => 'Completed',
                        'Ready for Pickup' => 'Ready for Pickup',
                        'Released' => 'Released',
                    ])
                    ->default('Pending')
                    ->required(),
            ]);
    }
}