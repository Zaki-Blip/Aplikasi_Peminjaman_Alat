<?php

namespace App\Filament\Resources\Assets\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ColumnGroup;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AssetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ColumnGroup::make('Detail Alat', [
                    ImageColumn::make('image')
                        ->label('Foto')
                        ->disk('public')
                        ->visibility('public')
                        ->imageSize(60)
                        ->square()
                        ->defaultImageUrl(url('/images/no-image.png')),
                    TextColumn::make('name')
                        ->label('Nama Alat')
                        ->searchable()
                        ->sortable(),
                    TextColumn::make('code')
                        ->label('Kode')
                        ->fontFamily(\Filament\Support\Enums\FontFamily::Mono)
                        ->searchable(),
                    TextColumn::make('category.name')
                        ->label('Kategori')
                        ->placeholder('-')
                        ->sortable()
                        ->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('purchase_price')
                        ->label('Harga Pembelian')
                        ->money('IDR', locale: 'id')
                        ->placeholder('-')
                        ->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('procurement_year')
                        ->label('Tahun Pengadaan')
                        ->placeholder('-')
                        ->toggleable(isToggledHiddenByDefault: true),
                    TextColumn::make('funding_source')
                        ->label('Sumber Dana')
                        ->placeholder('-')
                        ->toggleable(isToggledHiddenByDefault: true),
                ]),
                ColumnGroup::make('Kondisi & Stok', [
                    TextColumn::make('good_qty')
                        ->label('Baik')
                        ->numeric()
                        ->alignCenter(),
                    TextColumn::make('damaged_qty')
                        ->label('Rusak')
                        ->numeric()
                        ->alignCenter()
                        ->color(fn (int $state): string => $state > 0 ? 'warning' : 'gray'),
                    TextColumn::make('borrowed_qty')
                        ->label('Dipinjam')
                        ->numeric()
                        ->alignCenter(),
                    TextColumn::make('lost_qty')
                        ->label('Hilang')
                        ->numeric()
                        ->alignCenter()
                        ->color(fn (int $state): string => $state > 0 ? 'danger' : 'gray'),
                    TextColumn::make('total_qty')
                        ->label('Total')
                        ->numeric()
                        ->alignCenter()
                        ->sortable(),
                    TextColumn::make('available_qty')
                        ->label('Tersedia')
                        ->getStateUsing(fn ($record) => $record->good_qty - $record->borrowed_qty)
                        ->badge()
                        ->color(fn (int $state): string => match (true) {
                            $state <= 0 => 'danger',
                            $state <= 1 => 'warning',
                            default => 'success',
                        }),
                ]),

                IconColumn::make('is_available')
                    ->label('Aktif')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y • H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y • H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
                TernaryFilter::make('is_available')
                    ->label('Status Ketersediaan')
                    ->placeholder('Semua alat')
                    ->trueLabel('Tersedia')
                    ->falseLabel('Tidak tersedia'),
            ])
            ->recordActions([
                ViewAction::make(),
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada alat')
            ->emptyStateDescription('Tambahkan alat pertama Anda untuk mulai mengelola inventaris.')
            ->emptyStateIcon('heroicon-o-cube');
    }
}
