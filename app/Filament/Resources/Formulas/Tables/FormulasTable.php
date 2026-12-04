<?php

namespace App\Filament\Resources\Formulas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FormulasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('نام فرمول')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('items_count')
                    ->label('تعداد مواد')
                    ->counts('items')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                TextColumn::make('items_sum_quantity')
                    ->label('مجموع مقدار')
                    ->sum('items', 'quantity')
                    ->formatStateUsing(fn ($state): string => number_format((float) $state, 3))
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('فعال')
                    ->boolean(),

                TextColumn::make('description')
                    ->label('توضیحات')
                    ->limit(40)
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('تاریخ ثبت')
                    ->jalaliDateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            ->defaultSort('name');
    }
}
