<?php

namespace App\Filament\Resources\Classrooms\Schemas;

use App\Models\Major;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ClassroomForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Kelas')
                    ->description('Tentukan jurusan, nama, dan tingkat kelas.')
                    ->icon('heroicon-o-building-library')
                    ->schema([
                        Select::make('major_id')
                            ->required()
                            ->label('Jurusan')
                            ->relationship('Major', 'name')
                            ->options(Major::where('is_Active', true)->pluck('name', 'id'))
                            ->searchable(),
                        TextInput::make('name')
                            ->label('Nama Kelas')
                            ->placeholder('Contoh: X RPL 1')
                            ->required(),
                        Select::make('level')
                            ->required()
                            ->label('Tingkat')
                            ->options([
                                10 => 'Kelas X',
                                11 => 'Kelas XI',
                                12 => 'Kelas XII',
                            ]),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
