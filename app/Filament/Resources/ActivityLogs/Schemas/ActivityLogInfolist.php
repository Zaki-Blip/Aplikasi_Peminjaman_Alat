<?php

namespace App\Filament\Resources\ActivityLogs\Schemas;

use App\Filament\Resources\ActivityLogs\Tables\ActivityLogsTable;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ActivityLogInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Aktivitas')
                    ->description('Detail catatan aktivitas pengguna.')
                    ->icon('heroicon-o-clock')
                    ->schema([
                        TextEntry::make('causer.name')
                            ->label('Pengguna')
                            ->placeholder('-'),
                        TextEntry::make('description')
                            ->label('Aksi')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'created' => 'Dibuat',
                                'updated' => 'Diperbarui',
                                'deleted' => 'Dihapus',
                                default => (string) $state,
                            }),
                        TextEntry::make('subject_type')
                            ->label('Jenis Data')
                            ->formatStateUsing(fn ($state): string => ActivityLogsTable::subjectLabel($state))
                            ->placeholder('-'),
                        TextEntry::make('subject_id')
                            ->label('ID Data')
                            ->placeholder('-'),
                        TextEntry::make('created_at')
                            ->label('Waktu')
                            ->dateTime('d M Y • H:i'),
                    ])
                    ->columns(2),
            ]);
    }
}
