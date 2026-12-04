<?php

namespace App\Filament\Resources\Materials\Tables;

use App\Enums\MaterialTransactionType;
use App\Models\Material;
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

class MaterialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('نام ماده')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit')
                    ->label('واحد')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                TextColumn::make('stock')
                    ->label('موجودی')
                    ->state(function (Material $record): string {
                        $inQuantity = (float) ($record->in_quantity ?? 0);
                        $outQuantity = (float) ($record->out_quantity ?? 0);

                        return number_format($inQuantity - $outQuantity, 3).' '.$record->unit->getLabel();
                    })
                    ->color(fn (string $state): string => str_starts_with($state, '-') ? 'danger' : 'success'),

                IconColumn::make('is_active')
                    ->label('فعال')
                    ->boolean(),

                TextColumn::make('transactions_count')
                    ->label('تعداد تراکنش')
                    ->counts('transactions')
                    ->badge()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),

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
                ->withSum(
                    ['transactions as in_quantity' => fn (Builder $query): Builder => $query->where('type', MaterialTransactionType::In->value)],
                    'quantity',
                )
                ->withSum(
                    ['transactions as out_quantity' => fn (Builder $query): Builder => $query->where('type', MaterialTransactionType::Out->value)],
                    'quantity',
                ))
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->visible(fn (Material $record): bool => $record->transactions()->doesntExist()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (Collection $records, DeleteBulkAction $action): void {
                            $hasTransactions = Material::query()
                                ->whereKey($records->pluck('id'))
                                ->has('transactions')
                                ->exists();

                            if ($hasTransactions) {
                                Notification::make()
                                    ->title('مواد دارای تراکنش قابل حذف نیستند.')
                                    ->danger()
                                    ->send();

                                $action->halt();
                            }
                        }),
                ]),
            ])
            ->defaultSort('name');
    }
}
