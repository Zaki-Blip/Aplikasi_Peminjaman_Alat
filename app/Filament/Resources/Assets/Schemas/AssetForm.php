<?php

namespace App\Filament\Resources\Assets\Schemas;

use App\Models\Asset;
use App\Models\Category;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class AssetForm
{
    protected static function recalculateStock(Get $get, Set $set): void
    {
        $good = (int) $get('good_qty');
        $damaged = (int) $get('damaged_qty');
        $borrowed = (int) $get('borrowed_qty');
        $lost = (int) $get('lost_qty');

        // Aset yang masih bisa dipinjam
        $available = $good - $borrowed;

        // Total seluruh aset
        $total = $good + $damaged + $borrowed + $lost;

        $set('available_qty', max(0, $available));
        $set('total_qty', $total);
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Fieldset::make('Detail Aset')
                            ->schema([
                                Select::make('category_id')
                                    ->required()
                                    ->relationship('category', 'name')
                                    ->label('Kategori')
                                    ->searchable()
                                    ->reactive()
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        $category = Category::find($get('category_id'));

                                        if (! $category) {
                                            return;
                                        }

                                        $prefix = strtoupper(
                                            Str::substr($category->name, 0, 3)
                                        );

                                        $lastCode = Asset::where(
                                            'code',
                                            'like',
                                            $prefix . '%'
                                        )
                                            ->orderBy('code', 'desc')
                                            ->value('code');

                                        if ($lastCode) {
                                            $number = (int) substr($lastCode, 3);
                                            $nextNumber = $number + 1;
                                        } else {
                                            $nextNumber = 1;
                                        }

                                        $code = $prefix . str_pad(
                                            $nextNumber,
                                            3,
                                            '0',
                                            STR_PAD_LEFT
                                        );

                                        $set('code', $code);
                                    }),

                                TextInput::make('code')
                                    ->label('Kode Alat')
                                    ->helperText('Terisi otomatis dari kategori.')
                                    ->readOnly()
                                    ->reactive()
                                    ->required(),

                                TextInput::make('name')
                                    ->label('Nama Alat')
                                    ->placeholder('Contoh: Mikroskop Binokuler')
                                    ->required(),

                                TextInput::make('purchase_price')
                                    ->label('Harga Pembelian')
                                    ->prefix('Rp')
                                    ->numeric(),

                                TextInput::make('procurement_year')
                                    ->label('Tahun Pengadaan')
                                    ->numeric(),

                                TextInput::make('funding_source')
                                    ->label('Sumber Dana')
                                    ->placeholder('Contoh: BOS'),

                                RichEditor::make('description')
                                    ->label('Deskripsi')
                                    ->columnSpanFull()
                                    ->extraAttributes([
                                        'style' => 'min-height: 250px',
                                    ]),

                                FileUpload::make('image')
                                    ->label('Foto Alat')
                                    ->disk('public')
                                    ->directory('Asset Picture')
                                    ->default(null)
                                    ->columnSpanFull(),
                            ]),

                        Toggle::make('is_available')
                            ->label('Tersedia untuk Dipinjam')
                            ->required(),
                    ])
                    ->columnSpan(2),

                Fieldset::make('Kondisi & Stok')
                    ->schema([
                        TextInput::make('good_qty')
                            ->required()
                            ->label('Baik')
                            ->numeric()
                            ->default(0)
                            ->reactive()
                            ->afterStateUpdated(
                                fn (Get $get, Set $set) => self::recalculateStock($get, $set)
                            ),

                        TextInput::make('damaged_qty')
                            ->required()
                            ->label('Rusak')
                            ->numeric()
                            ->default(0)
                            ->reactive()
                            ->afterStateUpdated(
                                fn (Get $get, Set $set) => self::recalculateStock($get, $set)
                            ),

                        TextInput::make('borrowed_qty')
                            ->required()
                            ->label('Dipinjam')
                            ->numeric()
                            ->default(0)
                            ->reactive()
                            ->afterStateUpdated(
                                fn (Get $get, Set $set) => self::recalculateStock($get, $set)
                            ),

                        TextInput::make('lost_qty')
                            ->required()
                            ->label('Hilang')
                            ->numeric()
                            ->default(0)
                            ->reactive()
                            ->afterStateUpdated(
                                fn (Get $get, Set $set) => self::recalculateStock($get, $set)
                            ),

                        TextInput::make('available_qty')
                            ->numeric()
                            ->dehydrated(false)
                            ->label('Tersedia')
                            ->belowContent('Jumlah alat yang siap dipinjam.')
                            ->readOnly()
                            ->default(0)
                            ->afterStateHydrated(
                                fn (Get $get, Set $set) => self::recalculateStock($get, $set)
                            ),

                        TextInput::make('total_qty')
                            ->numeric()
                            ->required()
                            ->label('Total')
                            ->helperText('Total seluruh unit alat.')
                            ->default(0),
                    ])
                    ->columnSpan(1),
            ])
            ->columns(3);
    }
}
