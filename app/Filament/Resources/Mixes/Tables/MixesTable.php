<?php

namespace App\Filament\Resources\Mixes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MixesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('mixed_at')
                    ->label('تاریخ میکس')
                    ->jalaliDate()
                    ->sortable(),

                TextColumn::make('operator_name')
                    ->label('مسئول میکس')
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('transactions_count')
                    ->label('تعداد اقلام')
                    ->counts('transactions')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                TextColumn::make('transactions_sum_quantity')
                    ->label('مجموع مقدار')
                    ->sum('transactions', 'quantity')
                    ->formatStateUsing(fn ($state): string => number_format((float) $state, 3))
                    ->sortable(),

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
            ->filters([
                Filter::make('mixed_at')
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
                                fn (Builder $query): Builder => $query->whereDate('mixed_at', '>=', $data['from']),
                            )
                            ->when(
                                filled($data['until'] ?? null),
                                fn (Builder $query): Builder => $query->whereDate('mixed_at', '<=', $data['until']),
                            );
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('mixed_at', 'desc');
    }
}
