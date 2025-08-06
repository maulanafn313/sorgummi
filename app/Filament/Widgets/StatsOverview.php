<?php

namespace App\Filament\Widgets;

use App\Models\Partner;
use App\Models\Product;
use App\Models\Category;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Products', Product::count())
                ->label('Total Products')
                ->description('Total number of products available')
                ->icon('heroicon-o-shopping-bag')
                ->color('info'),

            Stat::make('Total Partners', Partner::count())
                ->label('Total Partners')
                ->description('Total number of partners available')
                ->color('info')
                ->icon('heroicon-o-users'),

            Stat::make('Total Categories', Category::count())
                ->label('Total Categories')
                ->description('Total number of categories available')
                ->color('info')
                ->icon('heroicon-o-rectangle-stack'),

            Stat::make('Best Seller Products', Product::where('is_best_seller', true)->count())
                ->label('Best Seller Products')
                ->description('Total number of best seller products available')
                ->color('info')
                ->icon('heroicon-o-star'),

            Stat::make('Featured Products', Product::where('is_featured', true)->count())
                ->label('Featured Products')
                ->description('Total number of featured products available')
                ->color('info')
                ->icon('heroicon-o-fire'),
        ];
    }
}
