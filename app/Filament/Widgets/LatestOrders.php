<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;

class LatestOrders extends TableWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Order::query())
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label('Order Number')
                    ->searchable(),

                TextColumn::make('customer.name')
                    ->label('Customer'),

                TextColumn::make('due_date')
                    ->label('Due Date')
                    ->date(),

                TextColumn::make('quantity')
                    ->label('Quantity'),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge(),
            ])->filters([
    SelectFilter::make('status')
        ->options([
            'Pending' => 'Pending',
            'In Progress' => 'In Progress',
            'Completed' => 'Completed',
            'Ready for Pickup' => 'Ready for Pickup',
            'Released' => 'Released',
        ]),
]);
;
    }
}