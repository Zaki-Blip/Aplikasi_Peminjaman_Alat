<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\ScopesTicketQueries;
use App\Support\TicketStatus;
use Filament\Widgets\ChartWidget;

class TicketStatusChart extends ChartWidget
{
    use ScopesTicketQueries;

    protected static ?int $sort = 3;

    protected ?string $heading = 'Komposisi Status';

    protected ?string $description = 'Distribusi seluruh transaksi peminjaman';

    protected int|string|array $columnSpan = 1;

    protected ?string $pollingInterval = '30s';

    protected function getData(): array
    {
        $counts = $this->scopedTickets()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $colors = [
            TicketStatus::BOOKED => '#4ea7fc',
            TicketStatus::BORROWED => '#5e6ad2',
            TicketStatus::VERIFYING => '#f2c94c',
            TicketStatus::RETURNED => '#27a644',
            TicketStatus::CANCELLED => '#eb5757',
        ];

        $labels = [];
        $data = [];
        $backgroundColors = [];

        foreach (TicketStatus::options() as $status => $label) {
            $labels[] = $label;
            $data[] = (int) ($counts[$status] ?? 0);
            $backgroundColors[] = $colors[$status];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Status',
                    'data' => $data,
                    'backgroundColor' => $backgroundColors,
                    'borderWidth' => 0,
                    'hoverOffset' => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'cutout' => '68%',
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels' => [
                        'color' => '#8a8f98',
                        'usePointStyle' => true,
                        'pointStyle' => 'circle',
                        'boxWidth' => 8,
                        'boxHeight' => 8,
                        'padding' => 14,
                        'font' => ['size' => 11],
                    ],
                ],
            ],
        ];
    }
}
