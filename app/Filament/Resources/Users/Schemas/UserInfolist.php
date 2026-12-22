<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pengguna')
                    ->icon('heroicon-o-user')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama'),
                        TextEntry::make('email')
                            ->label('Alamat Email')
                            ->icon('heroicon-o-envelope'),
                        TextEntry::make('roles.name')
                            ->label('Peran')
                            ->badge()
                            ->color('primary')
                            ->placeholder('-'),
                        TextEntry::make('email_verified_at')
                            ->label('Waktu Verifikasi Email')
                            ->dateTime('d M Y • H:i')
                            ->placeholder('Belum diverifikasi'),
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
