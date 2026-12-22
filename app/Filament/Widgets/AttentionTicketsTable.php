<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Tickets\TicketResource;
use App\Filament\Widgets\Concerns\ScopesTicketQueries;
use App\Models\Ticket;
use App\Support\TicketStatus;
use Filament\Support\Enums\FontFamily;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class AttentionTicketsTable extends TableWidget
{
    use ScopesTicketQueries;

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Perlu Tindakan')
            ->description('Menunggu persetujuan atau melewati tenggat')
            ->query(function (): Builder {
                $today = today()->toDateString();

                return $this->scopedTickets()
                    ->where(function (Builder $query) use ($today): void {
                        $query->where('status', TicketStatus::BOOKED)
                            ->orWhere(function (Builder $query) use ($today): void {
                                $query->whereIn('status', TicketStatus::activeStatuses())
                                    ->whereNotNull('due_at')
                                    ->whereDate('due_at', '<', $today);
                            });
                    })
                    ->orderByRaw('CASE WHEN status = ? THEN 0 ELSE 1 END', [TicketStatus::BOOKED])
                    ->orderBy('due_at')
                    ->limit(5);
            })
            ->columns([
                TextColumn::make('ticket_number')
                    ->label('No. Tiket')
                    ->fontFamily(FontFamily::Mono),
                TextColumn::make('asset.name')
                    ->label('Alat')
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => TicketStatus::label($state))
                    ->color(fn (string $state): string => TicketStatus::color($state)),
                TextColumn::make('due_at')
                    ->label('Tenggat')
                    ->date('d M Y')
                    ->placeholder('-')
                    ->description(function (Ticket $record): ?string {
                        if ($record->status === TicketStatus::BOOKED) {
                            return 'Menunggu persetujuan';
                        }

                        if (! $record->due_at) {
                            return null;
                        }

                        $lateDays = (int) $record->due_at->copy()->startOfDay()->diffInDays(today(), false);

                        return $lateDays > 0 ? "Terlambat {$lateDays} hari" : null;
                    })
                    ->color(fn (Ticket $record): string => $record->status !== TicketStatus::BOOKED
                        && $record->due_at
                        && $record->due_at->lt(today())
                            ? 'danger'
                            : 'gray'),
            ])
            ->paginated(false)
            ->recordUrl(fn (Ticket $record): ?string => TicketResource::canView($record)
                ? TicketResource::getUrl('view', ['record' => $record])
                : null)
            ->emptyStateHeading('Semua beres')
            ->emptyStateDescription('Tidak ada peminjaman yang perlu ditindaklanjuti saat ini.')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}
