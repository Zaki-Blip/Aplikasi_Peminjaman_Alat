<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Foto Profil')
                    ->icon('heroicon-o-camera')
                    ->schema([
                        ImageEntry::make('profile_picture')
                            ->hiddenLabel()
                            ->imageHeight(150)
                            ->alignCenter()
                            ->disk('public')
                            ->placeholder('Belum ada foto'),
                    ])
                    ->columnSpan(1),
                Section::make('Informasi Siswa')
                    ->icon('heroicon-o-academic-cap')
                    ->schema([
                        TextEntry::make('user.name')
                            ->label('Nama Siswa')
                            ->icon('heroicon-o-user-circle'),
                        TextEntry::make('classroom.name')
                            ->label('Kelas')
                            ->icon('heroicon-o-building-office')
                            ->placeholder('-'),
                        TextEntry::make('nisn')
                            ->label('NISN')
                            ->icon('heroicon-o-identification'),
                        TextEntry::make('gender')
                            ->label('Jenis Kelamin')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'male' => 'Laki-laki',
                                'female' => 'Perempuan',
                                default => (string) $state,
                            })
                            ->badge()
                            ->color(fn (?string $state): string => $state === 'male' ? 'info' : 'primary'),
                        TextEntry::make('phone_number')
                            ->label('Nomor Telepon')
                            ->icon('heroicon-o-phone'),
                        TextEntry::make('address')
                            ->label('Alamat')
                            ->icon('heroicon-o-map-pin')
                            ->placeholder('-'),
                    ])
                    ->columns(3)
                    ->columnSpan(2),
            ])
            ->columns(3);
    }
}
