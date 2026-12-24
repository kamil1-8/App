<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TailorTrackStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Customers', Customer::count())
                ->description('Registered customers')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Total Orders', Order::count())
                ->description('Recorded orders')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('success'),

            Stat::make('Total Products', Product::count())
                ->description('Available products and services')
                ->descriptionIcon('heroicon-m-archive-box')
                ->color('warning'),

            Stat::make('Total Payments', Payment::count())
                ->description('Recorded payment transactions')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('info'),

            Stat::make('Total Revenue', '₱' . number_format(Payment::where('status', 'Paid')->sum('amount'), 2))
                ->description('Total payments marked as Paid')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
        ];
    }
}