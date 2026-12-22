<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Assets\AssetResource;
use App\Models\Asset;
use Filament\Actions\Action;
use Filament\Support\Enums\IconPosition;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class LowStockAssetsTable extends TableWidget
{
    protected static ?int $sort = 6;

    protected int|string|array $columnSpan = 1;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Stok Menipis')
            ->description('Alat dengan sisa ketersediaan paling sedikit')
            ->query(fn (): Builder => Asset::query()
                ->with('category')
                ->whereRaw('(good_qty - borrowed_qty) <= 1')
                ->orderByRaw('(good_qty - borrowed_qty) asc')
                ->limit(5))
            ->columns([
                TextColumn::make('name')
                    ->label('Alat')
                    ->description(fn (Asset $record): string => (string) $record->code),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->placeholder('-'),
                TextColumn::make('available_qty')
                    ->label('Tersedia')
                    ->getStateUsing(fn (Asset $record): int => max(0, (int) $record->good_qty - (int) $record->borrowed_qty))
                    ->badge()
                    ->color(fn (int $state): string => $state <= 0 ? 'danger' : 'warning'),
                TextColumn::make('total_qty')
                    ->label('Total')
                    ->numeric(),
            ])
            ->paginated(false)
            ->recordUrl(fn (Asset $record): ?string => AssetResource::canView($record)
                ? AssetResource::getUrl('view', ['record' => $record])
                : null)
            ->headerActions([
                Action::make('viewAll')
                    ->label('Lihat semua')
                    ->icon('heroicon-m-arrow-right')
                    ->iconPosition(IconPosition::After)
                    ->link()
                    ->url(AssetResource::getUrl('index'))
                    ->visible(fn (): bool => AssetResource::canViewAny()),
            ])
            ->emptyStateHeading('Stok aman')
            ->emptyStateDescription('Semua alat memiliki ketersediaan yang cukup.')
            ->emptyStateIcon('heroicon-o-check-circle');
    }
}
