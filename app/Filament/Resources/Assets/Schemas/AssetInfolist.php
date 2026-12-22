<?php

namespace App\Filament\Resources\Assets\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AssetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Alat')
                    ->description('Identitas dan data pengadaan alat.')
                    ->icon('heroicon-o-cube')
                    ->schema([
                        ImageEntry::make('image')
                            ->label('Foto')
                            ->disk('public')
                            ->placeholder('-'),
                        TextEntry::make('name')
                            ->label('Nama Alat'),
                        TextEntry::make('code')
                            ->label('Kode Alat')
                            ->copyable(),
                        TextEntry::make('category.name')
                            ->label('Kategori')
                            ->placeholder('-'),
                        TextEntry::make('purchase_price')
                            ->label('Harga Pembelian')
                            ->money('IDR', locale: 'id')
                            ->placeholder('-'),
                        TextEntry::make('procurement_year')
                            ->label('Tahun Pengadaan')
                            ->placeholder('-'),
                        TextEntry::make('funding_source')
                            ->label('Sumber Dana')
                            ->placeholder('-'),
                        IconEntry::make('is_available')
                            ->label('Tersedia untuk Dipinjam')
                            ->boolean(),
                        TextEntry::make('description')
                            ->label('Deskripsi')
                            ->html()
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columns(3),
                Section::make('Kondisi & Stok')
                    ->description('Jumlah unit berdasarkan kondisi saat ini.')
                    ->icon('heroicon-o-squares-2x2')
                    ->schema([
                        TextEntry::make('good_qty')
                            ->label('Baik')
                            ->numeric(),
                        TextEntry::make('damaged_qty')
                            ->label('Rusak')
                            ->numeric(),
                        TextEntry::make('borrowed_qty')
                            ->label('Dipinjam')
                            ->numeric(),
                        TextEntry::make('lost_qty')
                            ->label('Hilang')
                            ->numeric(),
                        TextEntry::make('available_qty')
                            ->label('Tersedia')
                            ->state(fn ($record): int => max(0, (int) $record->good_qty - (int) $record->borrowed_qty))
                            ->badge()
                            ->color(fn (int $state): string => $state > 0 ? 'success' : 'danger'),
                        TextEntry::make('total_qty')
                            ->label('Total')
                            ->numeric(),
                    ])
                    ->columns(3),
                Section::make('Riwayat Data')
                    ->icon('heroicon-o-clock')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Dibuat Pada')
                            ->dateTime('d M Y • H:i')
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->label('Terakhir Diperbarui')
                            ->dateTime('d M Y • H:i')
                            ->placeholder('-'),
                    ])
                    ->columns(2)
                    ->collapsible(),
            ]);
    }
}
