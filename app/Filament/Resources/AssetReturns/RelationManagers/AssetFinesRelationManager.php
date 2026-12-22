<?php

namespace App\Filament\Resources\AssetReturns\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class AssetFinesRelationManager extends RelationManager
{
    protected static string $relationship = 'assetFines';

    protected static ?string $title = 'Denda Alat';

    protected static ?string $recordTitleAttribute = 'type';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('type')
                    ->label('Jenis Denda')
                    ->options([
                        'late' => 'Terlambat Pengembalian',
                        'damaged' => 'Rusak',
                        'lost' => 'Hilang',
                    ])
                    ->required()
                    ->live()
                    ->afterStateUpdated(function ($state, Set $set, $livewire) {
                        $record = $livewire->ownerRecord;
                        $ticket = $record->ticket;

                        if (! $state || ! $ticket) {
                            return;
                        }

                        // Lost
                        if ($state === 'lost') {
                            $set(
                                'amount',
                                $ticket->asset->purchase_price ?? 0
                            );

                            $set(
                                'noted',
                                'Dikenakan 100% dari harga pembelian karena alat hilang.'
                            );

                            return;
                        }

                        // Late Return
                        if ($state === 'late') {
                            if (! $ticket->due_at) {
                                return;
                            }

                            $due = Carbon::parse($ticket->due_at)
                                ->startOfDay();

                            $returned = Carbon::parse(
                                $record->returned_at ?? now()
                            )->startOfDay();

                            if ($returned->gt($due)) {
                                $days = $due->diffInDays($returned);

                                $set(
                                    'amount',
                                    $days * 5000
                                );

                                $set(
                                    'noted',
                                    "Terlambat {$days} hari. Tarif: Rp 5.000/hari."
                                );
                            } else {
                                $set('amount', 0);

                                $set(
                                    'noted',
                                    'Tidak ada denda keterlambatan. Dikembalikan tepat waktu.'
                                );
                            }

                            return;
                        }

                        // Damaged
                        if ($state === 'damaged') {
                            $set('amount', 0);

                            $set(
                                'noted',
                                'Jelaskan kerusakan dan biaya perbaikan di sini.'
                            );
                        }
                    }),

                TextInput::make('amount')
                    ->label('Nominal Denda')
                    ->prefix('Rp')
                    ->numeric()
                    ->required(),

                Textarea::make('noted')
                    ->label('Catatan')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('type')

            ->columns([
                TextColumn::make('type')
                    ->label('Jenis Denda')
                    ->badge()
                    ->color(
                        fn (string $state): string => match ($state) {
                            'late' => 'warning',
                            'damaged' => 'warning',
                            'lost' => 'danger',
                            default => 'gray',
                        }
                    )
                    ->formatStateUsing(
                        fn (string $state): string => match ($state) {
                            'late' => 'Terlambat Pengembalian',
                            'damaged' => 'Rusak',
                            'lost' => 'Hilang',
                            default => ucfirst($state),
                        }
                    ),

                TextColumn::make('amount')
                    ->label('Nominal Denda')
                    ->numeric()
                    ->money('IDR', locale: 'id'),

                TextColumn::make('noted')
                    ->label('Catatan')
                    ->limit(30)
                    ->wrap(),

                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y • H:i')
                    ->since(),
            ])

            ->filters([])

            ->headerActions([
                CreateAction::make(),
                AssociateAction::make(),
            ])

            ->recordActions([
                EditAction::make(),
                DissociateAction::make(),
                DeleteAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
