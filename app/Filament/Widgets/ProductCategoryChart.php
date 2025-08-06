<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\Category;
use Filament\Widgets\ChartWidget;

class ProductCategoryChart extends ChartWidget
{
    protected static ?string $heading = 'Product per Category';

    protected function getData(): array
    {
        $categories = Category::pluck('name', 'id');
        $data = [];

        foreach ($categories as $id => $name)
        {
            $data[] = [
                'label' => $name,
                'value' => Product::where('category_id', $id)->count(),
            ];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Products',
                    'data' => array_column($data, 'value'),
                    'backgroundColor' => '#3b82f6',
                ],
            ],
            'labels' => array_column($data, 'label'),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
