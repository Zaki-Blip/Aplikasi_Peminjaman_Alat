<?php

namespace App\Filament\Resources\Classrooms\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ClassroomInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Kelas')
                    ->icon('heroicon-o-building-library')
                    ->schema([
                        TextEntry::make('major.name')
                            ->label('Jurusan')
                            ->placeholder('-'),
                        TextEntry::make('name')
                            ->label('Nama Kelas'),
                        TextEntry::make('level')
                            ->label('Tingkat')
                            ->formatStateUsing(fn ($state): string => match ((int) $state) {
                                10 => 'Kelas X',
                                11 => 'Kelas XI',
                                12 => 'Kelas XII',
                                default => (string) $state,
                            }),
                        IconEntry::make('is_active')
                            ->label('Aktif')
                            ->boolean()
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
                    ->columns(2),
            ]);
    }
}
