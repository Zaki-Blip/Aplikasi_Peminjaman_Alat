<?php

namespace App\Filament\Resources\Tickets\Tables;

use App\Models\AssetFine;
use App\Models\AssetReturn;
use App\Models\User;
use App\Support\AssetCondition;
use App\Support\TicketStatus;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Support\Enums\FontFamily;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ticket_number')
                    ->label('No. Tiket')
                    ->fontFamily(FontFamily::Mono)
                    ->copyable()
                    ->searchable(),

                TextColumn::make('user.name')
                    ->label('Pemohon')
                    ->icon('heroicon-m-user')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('asset.name')
                    ->label('Alat')
                    ->icon('heroicon-m-cube')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('qty')
                    ->label('Jumlah')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('booked_at')
                    ->label('Waktu Reservasi')
                    ->dateTime('d M Y • H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('borrowed_at')
                    ->label('Waktu Pinjam')
                    ->dateTime('d M Y • H:i')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('due_at')
                    ->label('Batas Kembali')
                    ->date('d M Y')
                    ->sortable()
                    ->icon('heroicon-m-flag')
                    ->iconColor(function ($record) {
                        if (
                            in_array($record->status, [TicketStatus::BOOKED, TicketStatus::CANCELLED]) ||
                            ! $record->due_at
                        ) {
                            return 'gray';
                        }

                        $due = $record->due_at->copy()->startOfDay();

                        $isOverdue = now()
                            ->startOfDay()
                            ->isAfter($due);

                        $isLateReturn =
                            $record->status === TicketStatus::RETURNED &&
                            $record->returned_at &&
                            $record->returned_at
                                ->copy()
                                ->startOfDay()
                                ->isAfter($due);

                        return match (true) {
                            $record->status === TicketStatus::RETURNED =>
                                $isLateReturn ? 'warning' : 'success',

                            in_array($record->status, TicketStatus::activeStatuses()) =>
                                $isOverdue ? 'danger' : 'success',

                            default => 'gray',
                        };
                    })
                    ->description(function ($record) {
                        if (
                            in_array($record->status, [TicketStatus::BOOKED, TicketStatus::CANCELLED]) ||
                            ! $record->due_at
                        ) {
                            return null;
                        }

                        $due = $record->due_at->copy()->startOfDay();
                        $now = now()->startOfDay();
                        $returned = $record->returned_at?->copy()->startOfDay();

                        // Alat sudah dikembalikan
                        if ($record->status === TicketStatus::RETURNED && $returned) {
                            $diff = $due->diffInDays($returned, false);

                            return $diff > 0
                                ? "Dikembalikan terlambat {$diff} hari"
                                : 'Dikembalikan tepat waktu';
                        }

                        // Alat masih dipinjam
                        $diff = $now->diffInDays($due, false);

                        return match (true) {
                            $diff < 0 => 'Terlambat ' . abs($diff) . ' hari',
                            $diff === 0 => 'Jatuh tempo hari ini',
                            default => "{$diff} hari lagi",
                        };
                    }),

                TextColumn::make('returned_at')
                    ->label('Waktu Kembali')
                    ->dateTime('d M Y • H:i')
                    ->placeholder('-')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => TicketStatus::label($state))
                    ->color(fn (string $state): string => TicketStatus::color($state)),

                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime('d M Y • H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Terakhir Diperbarui')
                    ->dateTime('d M Y • H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->defaultSort('created_at', 'desc')

            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(TicketStatus::options()),

                Filter::make('overdue')
                    ->label('Terlambat')
                    ->query(fn (Builder $query): Builder => $query
                        ->whereIn('status', TicketStatus::activeStatuses())
                        ->whereNotNull('due_at')
                        ->whereDate('due_at', '<', today()))
                    ->toggle(),
            ])

            ->recordActions([
                // SETUJUI PEMINJAMAN — hanya Super Admin
                Action::make('approvedBorrowing')
                    ->label('Setujui Peminjaman')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->modalHeading('Setujui peminjaman ini?')
                    ->modalDescription('Status akan berubah menjadi dipinjam dan waktu pinjam dicatat otomatis.')
                    ->modalSubmitActionLabel('Setujui')
                    ->visible(function ($record) {
                        /** @var User|null $user */
                        $user = Auth::user();

                        return $record->status === TicketStatus::BOOKED
                            && $user?->hasAnyRole(['super_admin']);
                    })
                    ->action(
                        fn ($record) => $record->update([
                            'status' => TicketStatus::BORROWED,
                            'borrowed_at' => now(),
                        ])
                    )
                    ->button(),

                // TOLAK PEMINJAMAN — hanya Super Admin
                Action::make('cancelBorrowing')
                    ->label('Tolak')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Tolak pengajuan peminjaman?')
                    ->modalDescription('Pengajuan akan dibatalkan dan tidak dapat diproses kembali.')
                    ->modalSubmitActionLabel('Tolak Pengajuan')
                    ->visible(function ($record) {
                        /** @var User|null $user */
                        $user = Auth::user();

                        return $record->status === TicketStatus::BOOKED
                            && $user?->hasAnyRole(['super_admin']);
                    })
                    ->action(
                        fn ($record) => $record->update([
                            'status' => TicketStatus::CANCELLED,
                        ])
                    )
                    ->button(),

                // PENGGUNA MENGAJUKAN PENGEMBALIAN — hanya pemilik tiket atau Super Admin
                Action::make('verifyReturn')
                    ->label('Ajukan Pengembalian')
                    ->color('info')
                    ->requiresConfirmation()
                    ->modalHeading('Ajukan pengembalian alat?')
                    ->modalDescription('Admin akan memeriksa kondisi alat sebelum pengembalian diselesaikan.')
                    ->modalSubmitActionLabel('Ajukan')
                    ->visible(function ($record) {
                        /** @var User|null $user */
                        $user = Auth::user();

                        if ($record->status !== TicketStatus::BORROWED || ! $user) {
                            return false;
                        }

                        return $user->hasAnyRole(['super_admin'])
                            || $user->id === $record->user_id;
                    })
                    ->action(
                        fn ($record) => $record->update([
                            'status' => TicketStatus::VERIFYING,
                        ])
                    )
                    ->button(),

                // ADMIN MEMPROSES PENGEMBALIAN — hanya Super Admin
                Action::make('completed')
                    ->label('Selesaikan')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pengembalian Alat')
                    ->modalSubmitActionLabel('Konfirmasi Pengembalian')
                    ->modalWidth('md')
                    ->visible(function ($record) {
                        /** @var User|null $user */
                        $user = Auth::user();

                        return $record->status === TicketStatus::VERIFYING
                            && $user?->hasAnyRole(['super_admin']);
                    })

                    ->schema([
                        Select::make('condition')
                            ->label('Kondisi Alat')
                            ->required()
                            ->options(AssetCondition::options())
                            ->default(AssetCondition::GOOD),

                        Textarea::make('noted')
                            ->label('Catatan')
                            ->placeholder('Tambahkan keterangan kondisi alat bila perlu.')
                            ->rows(3),
                    ])

                    ->action(function ($record, array $data) {
                        DB::transaction(function () use ($record, $data) {

                            $returnTime = now();

                            $qty = $record->qty;

                            $asset = $record->asset;

                            $price = $asset?->purchase_price ?? 0;

                            /*
                             * Update ticket
                             */
                            $record->update([
                                'status' => TicketStatus::RETURNED,
                                'returned_at' => $returnTime,
                            ]);

                            /*
                             * Simpan data pengembalian
                             */
                            $assetReturn = AssetReturn::create([
                                'ticket_id' => $record->id,
                                'user_id' => $record->user_id,
                                'asset_id' => $record->asset_id,
                                'qty' => $qty,
                                'condition' => $data['condition'],
                                'noted' => $data['noted'] ?? null,
                                'returned_at' => $returnTime,
                            ]);

                            /*
                             * Hitung keterlambatan
                             */
                            $lateDays = 0;

                            if ($record->due_at) {
                                $lateDays = $record->due_at
                                    ->copy()
                                    ->startOfDay()
                                    ->diffInDays(
                                        $returnTime->startOfDay(),
                                        false
                                    );
                            }

                            /*
                             * Denda keterlambatan
                             * 1% dari harga aset x jumlah barang x jumlah hari
                             */
                            if ($lateDays > 0) {
                                AssetFine::create([
                                    'asset_return_id' => $assetReturn->id,
                                    'type' => 'late',
                                    'amount' => ($price * $qty * 0.01) * $lateDays,
                                    'noted' => "Terlambat {$lateDays} hari",
                                ]);
                            }

                            /*
                             * Denda berdasarkan kondisi aset
                             */
                            $fineRates = [
                                'damaged' => [
                                    'type' => 'damaged',
                                    'rate' => 0.30,
                                ],

                                'lost' => [
                                    'type' => 'lost',
                                    'rate' => 1.00,
                                ],
                            ];

                            if (isset($fineRates[$data['condition']])) {

                                $fine = $fineRates[$data['condition']];

                                AssetFine::create([
                                    'asset_return_id' => $assetReturn->id,
                                    'type' => $fine['type'],
                                    'amount' => ($price * $qty) * $fine['rate'],
                                    'noted' => 'Alat ' . AssetCondition::label($data['condition']),
                                ]);
                            }
                        });
                    })

                    ->button(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada peminjaman')
            ->emptyStateDescription('Buat peminjaman baru untuk mulai mencatat transaksi.')
            ->emptyStateIcon('heroicon-o-ticket');
    }
}
