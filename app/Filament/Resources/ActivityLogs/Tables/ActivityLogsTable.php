<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontFamily;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Spatie\Activitylog\Models\Activity;

class ActivityLogsTable
{
    public static function subjectLabel(?string $type): string
    {
        if (blank($type)) {
            return '-';
        }

        return match (class_basename($type)) {
            'Ticket' => 'Peminjaman',
            'AssetReturn' => 'Pengembalian',
            'AssetFine' => 'Denda',
            'Asset' => 'Aset',
            'Category' => 'Kategori',
            'Student' => 'Siswa',
            'Classroom' => 'Kelas',
            'Major' => 'Jurusan',
            'User' => 'Pengguna',
            'Role' => 'Peran',
            'Activity' => 'Log Aktivitas',
            default => class_basename($type),
        };
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('causer.name')
                    ->label('Pengguna')
                    ->icon('heroicon-m-user')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Aksi')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => match ($state) {
                        'created' => 'Dibuat',
                        'updated' => 'Diperbarui',
                        'deleted' => 'Dihapus',
                        default => (string) $state,
                    })
                    ->color(fn ($state) => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('subject_type')
                    ->label('Jenis Data')
                    ->formatStateUsing(fn ($state): string => self::subjectLabel($state))
                    ->badge()
                    ->color('gray'),
                TextColumn::make('subject_id')
                    ->label('ID Data')
                    ->fontFamily(FontFamily::Mono),
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y • H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('description')
                    ->label('Aksi')
                    ->options([
                        'created' => 'Dibuat',
                        'updated' => 'Diperbarui',
                        'deleted' => 'Dihapus',
                    ]),
                SelectFilter::make('subject_type')
                    ->label('Jenis Data')
                    ->options(fn (): array => Activity::query()
                        ->whereNotNull('subject_type')
                        ->distinct()
                        ->pluck('subject_type')
                        ->mapWithKeys(fn (string $type): array => [$type => self::subjectLabel($type)])
                        ->all()),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([]),
            ])
            ->emptyStateHeading('Belum ada aktivitas')
            ->emptyStateDescription('Aktivitas pengguna akan tercatat otomatis di sini.')
            ->emptyStateIcon('heroicon-o-clock');
    }
}
