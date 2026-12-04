<?php

namespace App\Filament\Widgets;

use App\Enums\MaterialTransactionType;
use App\Models\Material;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class MaterialStockOverviewTable extends TableWidget
{
    protected static ?int $sort = 6;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('موجودی و مصرف مواد')
            ->description('موجودی فعلی، مصرف ۷ و ۳۰ روز اخیر و برآورد روزهای باقی‌مانده')
            ->query(Material::query())
            ->modifyQueryUsing(fn (Builder $query): Builder => $query
                ->withSum(
                    ['transactions as in_quantity' => fn (Builder $query): Builder => $query->where('type', MaterialTransactionType::In->value)],
                    'quantity',
                )
                ->withSum(
                    ['transactions as out_quantity' => fn (Builder $query): Builder => $query->where('type', MaterialTransactionType::Out->value)],
                    'quantity',
                )
                ->withSum(
                    ['transactions as consumption_7' => fn (Builder $query): Builder => $query
                        ->where('type', MaterialTransactionType::Out->value)
                        ->whereDate('occurred_at', '>=', now()->subDays(6)->toDateString())],
                    'quantity',
                )
                ->withSum(
                    ['transactions as consumption_30' => fn (Builder $query): Builder => $query
                        ->where('type', MaterialTransactionType::Out->value)
                        ->whereDate('occurred_at', '>=', now()->subDays(29)->toDateString())],
                    'quantity',
                ))
            ->columns([
                TextColumn::make('name')
                    ->label('ماده')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('unit')
                    ->label('واحد')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('stock')
                    ->label('موجودی')
                    ->state(fn (Material $record): string => number_format(
                        ((float) ($record->in_quantity ?? 0)) - ((float) ($record->out_quantity ?? 0)),
                        2,
                    ).' '.$record->unit->getLabel())
                    ->color(fn (string $state): string => str_starts_with($state, '-') ? 'danger' : 'success'),

                TextColumn::make('consumption_7')
                    ->label('مصرف ۷ روز')
                    ->state(fn (Material $record): string => number_format((float) ($record->consumption_7 ?? 0), 2))
                    ->alignEnd(),

                TextColumn::make('consumption_30')
                    ->label('مصرف ۳۰ روز')
                    ->state(fn (Material $record): string => number_format((float) ($record->consumption_30 ?? 0), 2))
                    ->alignEnd(),

                TextColumn::make('avg_daily')
                    ->label('میانگین روزانه')
                    ->state(fn (Material $record): string => number_format((float) ($record->consumption_30 ?? 0) / 30, 2))
                    ->alignEnd(),

                TextColumn::make('days_remaining')
                    ->label('روزهای باقی‌مانده')
                    ->state(function (Material $record): string {
                        $stock = ((float) ($record->in_quantity ?? 0)) - ((float) ($record->out_quantity ?? 0));
                        $average = (float) ($record->consumption_30 ?? 0) / 30;

                        if ($average <= 0) {
                            return '—';
                        }

                        return number_format($stock / $average, 1);
                    })
                    ->badge()
                    ->color(function (string $state): string {
                        if ($state === '—') {
                            return 'gray';
                        }

                        $days = (float) $state;

                        return $days < 7 ? 'danger' : ($days < 30 ? 'warning' : 'success');
                    })
                    ->alignEnd(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('فعال'),
            ])
            ->defaultSort('name');
    }
}
