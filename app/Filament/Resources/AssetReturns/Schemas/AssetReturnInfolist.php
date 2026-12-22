<?php

namespace App\Filament\Resources\AssetReturns\Schemas;

use App\Support\AssetCondition;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AssetReturnInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Transaksi')
                    ->description('Referensi data untuk pengembalian alat ini.')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('ticket.ticket_number')
                                    ->label('No. Tiket')
                                    ->placeholder('-'),
                                TextEntry::make('user.name')
                                    ->label('Diverifikasi Oleh')
                                    ->placeholder('-'),
                                TextEntry::make('returned_at')
                                    ->label('Tanggal Pengembalian')
                                    ->dateTime('d M Y • H:i')
                                    ->placeholder('-'),
                            ]),
                    ]),
                Section::make('Detail Alat')
                    ->description('Kondisi alat yang dikembalikan.')
                    ->icon('heroicon-o-cube')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('asset.name')
                                    ->label('Nama Alat')
                                    ->placeholder('-'),
                                TextEntry::make('qty')
                                    ->label('Jumlah')
                                    ->numeric(),
                                TextEntry::make('condition')
                                    ->label('Kondisi Alat')
                                    ->badge()
                                    ->formatStateUsing(fn (string $state): string => AssetCondition::label($state))
                                    ->color(fn (string $state): string => AssetCondition::color($state)),
                            ]),
                    ]),
                Section::make('Catatan')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        TextEntry::make('noted')
                            ->label('Catatan')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
