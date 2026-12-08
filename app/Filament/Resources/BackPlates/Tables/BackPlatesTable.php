<?php

namespace App\Filament\Resources\BackPlates\Tables;

use App\Enums\BackPlateTransactionType;
use App\Models\BackPlate;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class BackPlatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product.name')
                    ->label('محصول')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('product.technical_code')
                    ->label('کد محصول')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('pad_type')
                    ->label('نوع لنت')
                    ->badge()
                    ->sortable(),

                IconColumn::make('has_special_shim_notch')
                    ->label('نک شیم')
                    ->boolean(),

                TextColumn::make('thickness')
                    ->label('ضخامت')
                    ->badge()
                    ->sortable(),

                TextColumn::make('production_method')
                    ->label('روش ساخت')
                    ->badge()
                    ->sortable(),

                TextColumn::make('stock')
                    ->label('موجودی')
                    ->state(fn (BackPlate $record): string => number_format(
                        ((int) ($record->in_quantity ?? 0)) - ((int) ($record->out_quantity ?? 0)),
                    ))
                    ->color(fn (string $state): string => str_starts_with($state, '-') ? 'danger' : 'success')
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        return $query->orderByRaw(
                            $direction === 'desc'
                                ? '(coalesce(in_quantity, 0) - coalesce(out_quantity, 0)) desc'
                                : '(coalesce(in_quantity, 0) - coalesce(out_quantity, 0)) asc',
                        );
                    }),

                TextColumn::make('stock_status')
                    ->label('وضعیت موجودی')
                    ->badge()
                    ->state(function (BackPlate $record): string {
                        $stock = ((int) ($record->in_quantity ?? 0)) - ((int) ($record->out_quantity ?? 0));

                        if ($stock < 0) {
                            return 'بحرانی';
                        }

                        return $record->low_stock_threshold > 0 && $stock <= $record->low_stock_threshold
                            ? 'کمبود'
                            : 'سالم';
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'بحرانی' => 'danger',
                        'کمبود' => 'warning',
                        default => 'success',
                    }),

                TextColumn::make('low_stock_threshold')
                    ->label('آستانه هشدار')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('unit_weight_grams')
                    ->label('وزن هر عدد (گرم)')
                    ->formatStateUsing(fn ($state): string => $state === null ? '—' : number_format((float) $state, 2))
                    ->sortable()
                    ->toggleable(),

                IconColumn::make('is_active')
                    ->label('فعال')
                    ->boolean(),

                TextColumn::make('notes')
                    ->label('یادداشت')
                    ->limit(40)
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->jalaliDateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->modifyQueryUsing(fn (Builder $query): Builder => $query
                ->with('product')
                ->withSum(
                    ['transactions as in_quantity' => fn (Builder $query): Builder => $query->where('type', BackPlateTransactionType::In->value)],
                    'quantity',
                )
                ->withSum(
                    ['transactions as out_quantity' => fn (Builder $query): Builder => $query->where('type', BackPlateTransactionType::Out->value)],
                    'quantity',
                ))
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->visible(fn (BackPlate $record): bool => $record->transactions()->doesntExist()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (Collection $records, DeleteBulkAction $action): void {
                            $hasTransactions = BackPlate::query()
                                ->whereKey($records->pluck('id'))
                                ->has('transactions')
                                ->exists();

                            if ($hasTransactions) {
                                Notification::make()
                                    ->title('بک‌پلیت‌های دارای تراکنش قابل حذف نیستند.')
                                    ->danger()
                                    ->send();

                                $action->halt();
                            }
                        }),
                ]),
            ])
            ->defaultSort('stock');
    }
}
