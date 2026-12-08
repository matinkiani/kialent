<?php

namespace App\Filament\Resources\BackPlateTransactions\Tables;

use App\Enums\BackPlateMovementType;
use App\Enums\BackPlateTransactionType;
use App\Models\BackPlate;
use App\Models\BackPlateTransaction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BackPlateTransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('backPlate')
                    ->label('بک‌پلیت')
                    ->state(fn (BackPlateTransaction $record): string => $record->backPlate->display_name),

                TextColumn::make('reason')
                    ->label('نوع گردش')
                    ->badge()
                    ->placeholder('—')
                    ->sortable(),

                TextColumn::make('type')
                    ->label('جهت')
                    ->badge()
                    ->sortable(),

                TextColumn::make('quantity')
                    ->label('تعداد')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('total_weight_kg')
                    ->label('وزن کل (کیلوگرم)')
                    ->formatStateUsing(fn ($state): string => $state === null ? '—' : number_format((float) $state, 3))
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('occurred_at')
                    ->label('تاریخ')
                    ->jalaliDate()
                    ->sortable(),

                TextColumn::make('order.order_number')
                    ->label('سفارش')
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('press.name')
                    ->label('پرس')
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('operator.name')
                    ->label('پرس‌کار')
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
                SelectFilter::make('reason')
                    ->label('نوع گردش')
                    ->options(BackPlateMovementType::class),

                SelectFilter::make('type')
                    ->label('جهت')
                    ->options(BackPlateTransactionType::class),

                SelectFilter::make('back_plate_id')
                    ->label('بک‌پلیت')
                    ->options(fn (): array => BackPlate::query()
                        ->with('product')
                        ->get()
                        ->mapWithKeys(fn (BackPlate $record): array => [$record->id => $record->display_name])
                        ->all())
                    ->searchable(),

                SelectFilter::make('press_id')
                    ->label('پرس')
                    ->relationship('press', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('operator_id')
                    ->label('پرس‌کار')
                    ->relationship('operator', 'name')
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
            ])
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['backPlate.product', 'order', 'press', 'operator']))
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('occurred_at', 'desc');
    }
}
