<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class LowStockAlert extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $lowStock = Product::where('stock', '<=', 5)->count();

        return [
            Stat::make('Low Stock Products', $lowStock)
                ->description('Products with 5 or fewer items')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($lowStock > 0 ? 'danger' : 'success'),
        ];
    }
}