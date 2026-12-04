<?php

namespace App\Filament\Resources\MaterialTransactions\Tables;

use App\Enums\MaterialTransactionType;
use App\Models\MaterialTransaction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class MaterialTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('material.name')
                    ->label('ماده')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('نوع')
                    ->badge()
                    ->sortable(),

                TextColumn::make('quantity')
                    ->label('مقدار')
                    ->state(fn (MaterialTransaction $record): string => number_format((float) $record->quantity, 3).' '.$record->material->unit->getLabel())
                    ->sortable(),

                TextColumn::make('occurred_at')
                    ->label('تاریخ')
                    ->jalaliDate()
                    ->sortable(),

                TextColumn::make('mix.mixed_at')
                    ->label('میکس')
                    ->jalaliDate()
                    ->placeholder('دستی')
                    ->toggleable(),

                TextColumn::make('reason')
                    ->label('دلیل / مرجع')
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('notes')
                    ->label('توضیحات')
                    ->limit(40)
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->jalaliDateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('نوع')
                    ->options(MaterialTransactionType::class),

                SelectFilter::make('material_id')
                    ->label('ماده')
                    ->relationship('material', 'name')
                    ->searchable()
                    ->preload(),

                Filter::make('occurred_at')
                    ->label('بازه تاریخ')
                    ->schema([
                        DatePicker::make('from')
                            ->label('از تاریخ')
                            ->jalali(),
                        DatePicker::make('until')
                            ->label('تا تاریخ')
                            ->jalali(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                filled($data['from'] ?? null),
                                fn (Builder $query): Builder => $query->whereDate('occurred_at', '>=', $data['from']),
                            )
                            ->when(
                                filled($data['until'] ?? null),
                                fn (Builder $query): Builder => $query->whereDate('occurred_at', '<=', $data['until']),
                            );
                    }),

                Filter::make('manual')
                    ->label('فقط ثبت دستی')
                    ->query(fn (Builder $query): Builder => $query->whereNull('mix_id')),
            ])
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['material', 'mix']))
            ->recordActions([
                EditAction::make()
                    ->visible(fn (MaterialTransaction $record): bool => $record->isManual()),

                DeleteAction::make()
                    ->visible(fn (MaterialTransaction $record): bool => $record->isManual()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (Collection $records, DeleteBulkAction $action): void {
                            if ($records->contains(fn (MaterialTransaction $record): bool => ! $record->isManual())) {
                                Notification::make()
                                    ->title('تراکنش‌های مربوط به میکس را از صفحه میکس مدیریت کنید.')
                                    ->danger()
                                    ->send();

                                $action->halt();
                            }
                        }),
                ]),
            ])
            ->defaultSort('occurred_at', 'desc');
    }
}
