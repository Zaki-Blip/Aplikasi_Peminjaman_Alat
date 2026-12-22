<?php

namespace App\Filament\Resources\AssetReturns\Schemas;

use App\Models\Ticket;
use App\Support\AssetCondition;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class AssetReturnForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Pengembalian')
                    ->description('Pilih tiket peminjaman lalu catat kondisi alat yang dikembalikan.')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->schema([
                        Select::make('ticket_id')
                            ->label('No. Tiket')
                            ->relationship('ticket', 'ticket_number', function ($query, $operation, $record) {
                                if ($operation === 'create') {
                                    return $query->where('status', 'verifying');
                                }

                                return $query;
                            })
                            ->disabled(fn ($operation) => $operation === 'edit')
                            ->dehydrated()
                            ->afterStateUpdated(fn ($state, $set) => $set('asset_id', Ticket::find($state)?->asset_id))
                            ->live(),
                        Select::make('user_id')
                            ->label('Diverifikasi Oleh')
                            ->relationship('user', 'name')
                            ->default(Auth::id())
                            ->hidden()
                            ->dehydrated(),
                        Select::make('asset_id')
                            ->label('Nama Alat')
                            ->relationship('asset', 'name')
                            ->dehydrated()
                            ->disabled(),
                        TextInput::make('qty')
                            ->label('Jumlah')
                            ->numeric()
                            ->required()
                            ->default(fn (callable $get) => Ticket::find($get('ticket_id'))?->qty ?? 1)
                            ->readOnly(),
                        Select::make('condition')
                            ->label('Kondisi Alat')
                            ->options(AssetCondition::options())
                            ->default(AssetCondition::GOOD)
                            ->required(),
                        DateTimePicker::make('returned_at')
                            ->required()
                            ->default(fn () => Carbon::now())
                            ->hidden(),
                        Textarea::make('noted')
                            ->label('Catatan')
                            ->placeholder('Tambahkan keterangan kondisi alat bila perlu.')
                            ->rows(3)
                            ->default(null)
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
