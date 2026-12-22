<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopesTicketQueries;
use Filament\Widgets\ChartWidget;

class TicketTrendChart extends ChartWidget
{
    use ScopesTicketQueries;

    protected static ?int $sort = 2;

    protected ?string $heading = 'Tren Peminjaman';

    protected ?string $description = 'Jumlah peminjaman baru dalam 7 hari terakhir';

    protected int|string|array $columnSpan = 1;

    protected ?string $pollingInterval = '30s';

    protected function getData(): array
    {
        $start = today()->subDays(6);

        $rows = $this->scopedTickets()
            ->where('created_at', '>=', $start->copy()->startOfDay())
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $labels = [];
        $values = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $start->copy()->addDays($i);

            $labels[] = $date->translatedFormat('D, d M');
            $values[] = (int) ($rows[$date->toDateString()] ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Peminjaman',
                    'data' => $values,
                    'borderColor' => '#5e6ad2',
                    'backgroundColor' => 'rgba(94, 106, 210, 0.14)',
                    'fill' => true,
                    'tension' => 0.35,
                    'borderWidth' => 2,
                    'pointRadius' => 3,
                    'pointHoverRadius' => 5,
                    'pointBackgroundColor' => '#5e6ad2',
                    'pointBorderColor' => '#5e6ad2',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'maintainAspectRatio' => false,
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],
            'scales' => [
                'x' => [
                    'grid' => ['display' => false],
                    'border' => ['display' => false],
                    'ticks' => [
                        'color' => '#8a8f98',
                        'font' => ['size' => 11],
                    ],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'grid' => ['color' => 'rgba(138, 143, 152, 0.12)'],
                    'border' => ['display' => false],
                    'ticks' => [
                        'precision' => 0,
                        'color' => '#8a8f98',
                        'font' => ['size' => 11],
                    ],
                ],
            ],
        ];
    }
}
