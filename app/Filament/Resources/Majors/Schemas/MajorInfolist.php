<?php

namespace App\Filament\Resources\Majors\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MajorInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Jurusan')
                    ->icon('heroicon-o-book-open')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama Jurusan'),
                        TextEntry::make('code')
                            ->label('Kode Jurusan'),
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
