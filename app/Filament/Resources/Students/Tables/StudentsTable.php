<?php

namespace App\Filament\Resources\Students\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->contentGrid([
                'xl' => 4,
                'lg' => 3,
                'md' => 3,
            ])
            ->columns([
                Grid::make([
                    'default' => 1,
                ])->schema([
                    Stack::make([
                        ImageColumn::make('profile_picture')
                            ->label('Foto Profil')
                            ->imageSize(100)
                            ->disk('public')
                            ->width(100),
                        TextColumn::make('user.name')
                            ->label('Nama Siswa')
                            ->sortable()
                            ->weight(FontWeight::Bold)
                            ->searchable(),
                        TextColumn::make('nisn')
                            ->label('NISN')
                            ->icon(Heroicon::Identification)
                            ->searchable()
                            ->sortable(),
                        TextColumn::make('classroom.name')
                            ->label('Kelas')
                            ->icon(Heroicon::BuildingOffice)
                            ->placeholder('-')
                            ->sortable(),
                        TextColumn::make('phone_number')
                            ->label('Nomor Telepon')
                            ->icon(Heroicon::Phone)
                            ->searchable(),
                        TextColumn::make('gender')
                            ->label('Jenis Kelamin')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'male' => 'Laki-laki',
                                'female' => 'Perempuan',
                                default => (string) $state,
                            })
                            ->badge()
                            ->color(fn (?string $state): string => $state === 'male' ? 'info' : 'primary'),
                    ]),
                ]),
            ])
            ->filters([
                SelectFilter::make('classroom_id')
                    ->label('Kelas')
                    ->relationship('classroom', 'name'),
                SelectFilter::make('gender')
                    ->label('Jenis Kelamin')
                    ->options([
                        'male' => 'Laki-laki',
                        'female' => 'Perempuan',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()
                    ->modalHeading(fn ($record) => $record->user->name),
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada siswa')
            ->emptyStateDescription('Tambahkan data siswa untuk mulai mencatat peminjaman.')
            ->emptyStateIcon('heroicon-o-academic-cap');
    }
}
