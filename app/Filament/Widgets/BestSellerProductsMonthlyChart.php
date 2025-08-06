<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\ChartWidget;

class BestSellerProductsMonthlyChart extends ChartWidget
{
    protected static ?string $heading = 'Best Seller Products per Month';

    protected function getData(): array
    {
        $results = Product::selectRaw('MONTH(created_at) as month, Year(created_at) as year, COUNT(*) as total')
            ->where('is_best_seller', true)
            ->groupBy('month', 'year')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $labels = [];
        $data= [];

        foreach($results as $result)
        {
            $labels[] = $result->year . '-' . str_pad($result->month, 2, '0', STR_PAD_LEFT);
            $data[] = $result->total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Best Seller Products',
                    'data' => $data,
                    'borderColor' => '#f59e42',
                    'backgroundColor' => 'rgba(245,158,66,0.2)',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
