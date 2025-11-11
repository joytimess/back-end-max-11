<?php

namespace App\Filament\Widgets;

use App\Models\Work;
use Filament\Widgets\ChartWidget;

class WorkPostChart extends ChartWidget
{
    protected static ?string $heading = 'Work Chart';

    protected function getData(): array
    {
        $dataImages = Work::where('category', 'Image')->count();
        $dataVideos = Work::where('category', 'Video')->count();
        return [
            'datasets' => [
                [
                    'label' => 'Image vs Video',
                    'data' => [$dataImages, $dataVideos],
                    'backgroundColor' => [
                        '#8C00FF',
                        '#FFC400',
                    ],
                ]
            ],
            'labels' => ['Image', 'Video'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
            'scales' => [
                'x' => [
                    'display' => false,
                    'grid' => ['display' => false],
                ],
                'y' => [
                    'display' => false,
                    'grid' => ['display' => false],
                ],
            ],
        ];
    }
}
