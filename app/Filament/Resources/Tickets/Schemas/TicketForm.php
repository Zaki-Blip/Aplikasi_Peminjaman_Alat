<?php

namespace App\Filament\Resources\Tickets\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Peminjaman')
                    ->description('Tentukan pemohon, alat yang dipinjam, dan batas waktu pengembalian.')
                    ->icon('heroicon-o-ticket')
                    ->schema([
                        Select::make('user_id')
                            ->label('Pemohon')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->required(),
                        Select::make('asset_id')
                            ->label('Alat')
                            ->relationship('asset', 'name')
                            ->searchable()
                            ->required(),
                        DatePicker::make('due_at')
                            ->label('Batas Pengembalian')
                            ->helperText('Tanggal alat harus dikembalikan.'),
                        Textarea::make('note')
                            ->label('Catatan Tambahan')
                            ->placeholder('Contoh: dipakai untuk praktik di laboratorium.')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }
}
