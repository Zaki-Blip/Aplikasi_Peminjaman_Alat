<?php

namespace App\Filament\Resources\Majors\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MajorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Jurusan')
                    ->description('Nama dan kode jurusan yang digunakan di sekolah.')
                    ->icon('heroicon-o-book-open')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Jurusan')
                            ->placeholder('Contoh: Rekayasa Perangkat Lunak')
                            ->required(),
                        TextInput::make('code')
                            ->label('Kode Jurusan')
                            ->placeholder('Contoh: RPL')
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
