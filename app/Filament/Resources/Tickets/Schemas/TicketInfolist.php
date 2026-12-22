<?php

namespace App\Filament\Resources\Tickets\Schemas;

use App\Support\TicketStatus;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TicketInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Peminjaman')
                    ->description('Ringkasan transaksi peminjaman.')
                    ->icon('heroicon-o-ticket')
                    ->schema([
                        TextEntry::make('ticket_number')
                            ->label('No. Tiket')
                            ->copyable(),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => TicketStatus::label($state))
                            ->color(fn (string $state): string => TicketStatus::color($state)),
                        TextEntry::make('qty')
                            ->label('Jumlah')
                            ->numeric(),
                        TextEntry::make('user.name')
                            ->label('Pemohon')
                            ->placeholder('-'),
                        TextEntry::make('asset.name')
                            ->label('Alat')
                            ->placeholder('-'),
                        TextEntry::make('note')
                            ->label('Catatan')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(3),
                Section::make('Linimasa')
                    ->description('Tanggal penting selama proses peminjaman.')
                    ->icon('heroicon-o-clock')
                    ->schema([
                        TextEntry::make('booked_at')
                            ->label('Dibuat')
                            ->dateTime('d M Y • H:i'),
                        TextEntry::make('borrowed_at')
                            ->label('Dipinjam')
                            ->dateTime('d M Y • H:i')
                            ->placeholder('-'),
                        TextEntry::make('due_at')
                            ->label('Batas Kembali')
                            ->date('d M Y')
                            ->placeholder('-'),
                        TextEntry::make('returned_at')
                            ->label('Dikembalikan')
                            ->dateTime('d M Y • H:i')
                            ->placeholder('-'),
                        TextEntry::make('created_at')
                            ->label('Dibuat Pada')
                            ->dateTime('d M Y • H:i')
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->label('Terakhir Diperbarui')
                            ->dateTime('d M Y • H:i')
                            ->placeholder('-'),
                    ])
                    ->columns(3),
            ]);
    }
}
