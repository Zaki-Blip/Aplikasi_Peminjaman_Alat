<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pengguna')
                    ->description('Data akun dan peran pengguna di panel admin.')
                    ->icon('heroicon-o-user')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->placeholder('Nama lengkap pengguna')
                            ->required(),
                        TextInput::make('email')
                            ->label('Alamat Email')
                            ->email()
                            ->placeholder('nama@sekolah.sch.id')
                            ->required(),
                        Select::make('roles')
                            ->relationship('roles', 'name')
                            ->multiple()
                            ->preload()
                            ->label('Peran')
                            ->searchable(),
                        DateTimePicker::make('email_verified_at')
                            ->label('Waktu Verifikasi Email'),
                        TextInput::make('password')
                            ->label('Kata Sandi')
                            ->password()
                            ->helperText('Kosongkan saat mengubah pengguna untuk mempertahankan kata sandi lama.')
                            ->required(fn (string $operation) => $operation === 'create')
                            ->dehydrated(fn ($state) => filled($state))
                            ->dehydrateStateUsing(fn ($state) => bcrypt($state)),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
