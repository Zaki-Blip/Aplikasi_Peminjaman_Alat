<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\AttentionTicketsTable;
use App\Filament\Widgets\LatestTicketsTable;
use App\Filament\Widgets\LowStockAssetsTable;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\TicketStatusChart;
use App\Filament\Widgets\TicketTrendChart;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dashboard';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?int $navigationSort = -2;

    public function getTitle(): string|Htmlable
    {
        return 'Dashboard';
    }

    public function getColumns(): int|array
    {
        return 2;
    }

    /**
     * @return array<class-string>
     */
    public function getWidgets(): array
    {
        return [
            StatsOverview::class,
            TicketTrendChart::class,
            TicketStatusChart::class,
            LatestTicketsTable::class,
            AttentionTicketsTable::class,
            LowStockAssetsTable::class,
        ];
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Html::make(fn (): string => view('filament.pages.dashboard-hero')->render())
                    ->columnSpanFull(),
                $this->getWidgetsContentComponent()
                    ->columnSpanFull(),
            ]);
    }
}
