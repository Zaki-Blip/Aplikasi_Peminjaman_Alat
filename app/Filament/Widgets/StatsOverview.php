<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AssetReturns\AssetReturnResource;
use App\Filament\Resources\Assets\AssetResource;
use App\Filament\Resources\Tickets\TicketResource;
use App\Filament\Widgets\Concerns\ScopesTicketQueries;
use App\Models\Asset;
use App\Models\AssetFine;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class StatsOverview extends StatsOverviewWidget
{
    use ScopesTicketQueries;

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $stock = Asset::query()
            ->selectRaw('COUNT(*) as total_assets, COALESCE(SUM(total_qty), 0) as total_qty, COALESCE(SUM(good_qty), 0) as good_qty, COALESCE(SUM(borrowed_qty), 0) as borrowed_qty')
            ->first();

        $totalAssets = (int) ($stock->total_assets ?? 0);
        $totalQty = (int) ($stock->total_qty ?? 0);
        $availableQty = max(0, (int) ($stock->good_qty ?? 0) - (int) ($stock->borrowed_qty ?? 0));

        $ticketCounts = $this->scopedTickets()
            ->selectRaw(
                'COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as pending,
                 COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as borrowed,
                 COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as verifying,
                 COALESCE(SUM(CASE WHEN status IN (?, ?) AND due_at IS NOT NULL AND due_at < ? THEN 1 ELSE 0 END), 0) as overdue',
                [
                    'booked',
                    'borrowed',
                    'verifying',
                    'borrowed',
                    'verifying',
                    today()->toDateString(),
                ],
            )
            ->first();

        $pending = (int) ($ticketCounts->pending ?? 0);
        $borrowed = (int) ($ticketCounts->borrowed ?? 0);
        $verifying = (int) ($ticketCounts->verifying ?? 0);
        $overdue = (int) ($ticketCounts->overdue ?? 0);

        $finesQuery = AssetFine::query();

        if (! $this->canViewAllTickets()) {
            $finesQuery->whereHas(
                'assetReturn.ticket',
                fn (Builder $query): Builder => $query->where('user_id', Auth::id()),
            );
        }

        $finesTotal = (float) (clone $finesQuery)->sum('amount');
        $finesCount = (clone $finesQuery)->count();

        $assetUrl = AssetResource::canViewAny() ? AssetResource::getUrl('index') : null;
        $ticketUrl = TicketResource::canViewAny() ? TicketResource::getUrl('index') : null;
        $returnUrl = AssetReturnResource::canViewAny() ? AssetReturnResource::getUrl('index') : null;

        return [
            $this->withUrl(
                Stat::make('Total Alat', number_format($totalQty, 0, ',', '.'))
                    ->description("{$totalAssets} jenis alat terdaftar")
                    ->icon('heroicon-o-cube')
                    ->color('primary'),
                $assetUrl,
            ),
            $this->withUrl(
                Stat::make('Tersedia', number_format($availableQty, 0, ',', '.'))
                    ->description('Siap dipinjam')
                    ->descriptionIcon('heroicon-m-check-circle', IconPosition::After)
                    ->descriptionColor('success')
                    ->icon('heroicon-o-check-badge')
                    ->color('success'),
                $assetUrl,
            ),
            $this->withUrl(
                Stat::make('Sedang Dipinjam', number_format($borrowed, 0, ',', '.'))
                    ->description("{$verifying} menunggu verifikasi")
                    ->descriptionIcon('heroicon-m-arrow-path', IconPosition::After)
                    ->icon('heroicon-o-arrow-trending-up')
                    ->color('info'),
                $ticketUrl,
            ),
            $this->withUrl(
                Stat::make('Menunggu Persetujuan', number_format($pending, 0, ',', '.'))
                    ->description($pending > 0 ? 'Perlu segera diproses' : 'Tidak ada pengajuan baru')
                    ->descriptionIcon('heroicon-m-clock', IconPosition::After)
                    ->descriptionColor($pending > 0 ? 'warning' : 'gray')
                    ->icon('heroicon-o-inbox-arrow-down')
                    ->color('warning'),
                $ticketUrl,
            ),
            $this->withUrl(
                Stat::make('Terlambat', number_format($overdue, 0, ',', '.'))
                    ->description($overdue > 0 ? 'Melewati batas pengembalian' : 'Semua kembali tepat waktu')
                    ->descriptionIcon('heroicon-m-exclamation-triangle', IconPosition::After)
                    ->descriptionColor($overdue > 0 ? 'danger' : 'success')
                    ->icon('heroicon-o-exclamation-triangle')
                    ->color($overdue > 0 ? 'danger' : 'success'),
                $ticketUrl,
            ),
            $this->withUrl(
                Stat::make('Total Denda', 'Rp ' . number_format($finesTotal, 0, ',', '.'))
                    ->description("{$finesCount} denda tercatat")
                    ->descriptionIcon('heroicon-m-banknotes', IconPosition::After)
                    ->icon('heroicon-o-banknotes')
                    ->color('gray'),
                $returnUrl,
            ),
        ];
    }

    private function withUrl(Stat $stat, ?string $url): Stat
    {
        if (filled($url)) {
            $stat->url($url);
        }

        return $stat;
    }
}
