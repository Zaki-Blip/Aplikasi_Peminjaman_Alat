<?php

namespace App\Filament\Resources\Classrooms\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ClassroomsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Kelas')
                    ->weight('semibold')
                    ->searchable(),
                TextColumn::make('major.name')
                    ->label('Jurusan')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('level')
                    ->label('Tingkat')
                    ->formatStateUsing(fn ($state): string => match ((int) $state) {
                        10 => 'Kelas X',
                        11 => 'Kelas XI',
                        12 => 'Kelas XII',
                        default => (string) $state,
                    })
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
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
                SelectFilter::make('major_id')
                    ->label('Jurusan')
                    ->relationship('Major', 'name'),
                SelectFilter::make('level')
                    ->label('Tingkat')
                    ->options([
                        10 => 'Kelas X',
                        11 => 'Kelas XI',
                        12 => 'Kelas XII',
                    ]),
                TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('Semua kelas')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif'),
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
            ->emptyStateHeading('Belum ada kelas')
            ->emptyStateDescription('Tambahkan kelas untuk mengelompokkan data siswa.')
            ->emptyStateIcon('heroicon-o-building-library');
    }
}
