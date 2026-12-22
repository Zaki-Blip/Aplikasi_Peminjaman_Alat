<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Tickets\TicketResource;
use App\Filament\Widgets\Concerns\ScopesTicketQueries;
use App\Models\Ticket;
use App\Support\TicketStatus;
use Filament\Actions\Action;
use Filament\Support\Enums\FontFamily;
use Filament\Support\Enums\IconPosition;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LatestTicketsTable extends TableWidget
{
    use ScopesTicketQueries;

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Peminjaman Terbaru')
            ->description('Lima transaksi terakhir yang masuk')
            ->query(fn (): Builder => $this->scopedTickets()->latest()->limit(5))
            ->columns([
                TextColumn::make('ticket_number')
                    ->label('No. Tiket')
                    ->fontFamily(FontFamily::Mono)
                    ->copyable(),
                TextColumn::make('user.name')
                    ->label('Pemohon')
                    ->icon('heroicon-m-user')
                    ->placeholder('-'),
                TextColumn::make('asset.name')
                    ->label('Alat')
                    ->icon('heroicon-m-cube')
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => TicketStatus::label($state))
                    ->color(fn (string $state): string => TicketStatus::color($state)),
                TextColumn::make('due_at')
                    ->label('Batas Kembali')
                    ->date('d M Y')
                    ->placeholder('-')
                    ->color(fn (Ticket $record): string => $record->due_at
                        && in_array($record->status, TicketStatus::activeStatuses())
                        && $record->due_at->lt(today())
                            ? 'danger'
                            : 'gray'),
            ])
            ->paginated(false)
            ->recordUrl(fn (Ticket $record): ?string => TicketResource::canView($record)
                ? TicketResource::getUrl('view', ['record' => $record])
                : null)
            ->headerActions([
                Action::make('viewAll')
                    ->label('Lihat semua')
                    ->icon('heroicon-m-arrow-right')
                    ->iconPosition(IconPosition::After)
                    ->link()
                    ->url(TicketResource::getUrl('index'))
                    ->visible(fn (): bool => TicketResource::canViewAny()),
            ])
            ->emptyStateHeading('Belum ada peminjaman')
            ->emptyStateDescription('Transaksi peminjaman yang dibuat akan muncul di sini.')
            ->emptyStateIcon('heroicon-o-ticket');
    }
}
