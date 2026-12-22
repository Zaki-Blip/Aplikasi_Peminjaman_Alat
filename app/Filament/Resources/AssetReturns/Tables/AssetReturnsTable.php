<?php

namespace App\Filament\Resources\AssetReturns\Tables;

use App\Support\AssetCondition;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontFamily;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AssetReturnsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ticket.ticket_number')
                    ->label('No. Tiket')
                    ->fontFamily(FontFamily::Mono)
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('asset.name')
                    ->label('Nama Alat')
                    ->icon('heroicon-m-cube')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('qty')
                    ->label('Jumlah')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('condition')
                    ->label('Kondisi Alat')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => AssetCondition::label($state))
                    ->color(fn (string $state): string => AssetCondition::color($state)),
                TextColumn::make('returned_at')
                    ->label('Tanggal Pengembalian')
                    ->dateTime('d M Y • H:i')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Diverifikasi Oleh')
                    ->icon('heroicon-m-user')
                    ->placeholder('-')
                    ->sortable(),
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
            ->defaultSort('returned_at', 'desc')
            ->filters([
                SelectFilter::make('condition')
                    ->label('Kondisi Alat')
                    ->options(AssetCondition::options()),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada pengembalian')
            ->emptyStateDescription('Pengembalian alat yang dicatat akan muncul di sini.')
            ->emptyStateIcon('heroicon-o-arrow-uturn-left');
    }
}
