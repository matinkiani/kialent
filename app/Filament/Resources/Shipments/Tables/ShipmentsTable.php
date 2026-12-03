<?php

namespace App\Filament\Resources\Shipments\Tables;

use App\Models\Shipment;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\Indicator;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ShipmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('shipment_number')
                    ->label('شماره حواله')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('order.customer.name')
                    ->label('مشتری')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('order.order_number')
                    ->label('شماره سفارش')
                    ->searchable()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('driver_name')
                    ->label('راننده')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('total_master_boxes')
                    ->label('کارتن مادر')
                    ->numeric(locale: 'en')
                    ->sortable(),

                TextColumn::make('total_weight')
                    ->label('وزن کل')
                    ->numeric(decimalPlaces: 3, locale: 'en')
                    ->suffix(' کیلوگرم')
                    ->sortable(),

                TextColumn::make('shipped_at')
                    ->label('تاریخ خروج')
                    ->jalaliDate()
                    ->sortable(),
            ])
            ->defaultSort('shipped_at', direction: 'desc')
            ->filters([
                SelectFilter::make('driver_name')
                    ->label('فرستنده / راننده')
                    ->options(fn (): array => Shipment::query()
                        ->whereNotNull('driver_name')
                        ->where('driver_name', '!=', '')
                        ->distinct()
                        ->orderBy('driver_name')
                        ->pluck('driver_name', 'driver_name')
                        ->all())
                    ->searchable(),

                SelectFilter::make('customer')
                    ->label('مشتری')
                    ->relationship('order.customer', 'name')
                    ->searchable()
                    ->preload(),

                Filter::make('shipped_at')
                    ->label('تاریخ خروج')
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
                                fn (Builder $query): Builder => $query->whereDate('shipped_at', '>=', $data['from']),
                            )
                            ->when(
                                filled($data['until'] ?? null),
                                fn (Builder $query): Builder => $query->whereDate('shipped_at', '<=', $data['until']),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];

                        if (filled($data['from'] ?? null)) {
                            $indicators[] = Indicator::make('از '.jalali($data['from'])->format('Y/m/d'))
                                ->removeField('from');
                        }

                        if (filled($data['until'] ?? null)) {
                            $indicators[] = Indicator::make('تا '.jalali($data['until'])->format('Y/m/d'))
                                ->removeField('until');
                        }

                        return $indicators;
                    }),
            ])
            ->recordActions([
                // ViewAction::make(),
                // دکمه چاپ حواله برای راننده
                Action::make('printGatePass')
                    ->label('چاپ')
                    ->icon('heroicon-o-printer')
                    ->color('success')
                    ->openUrlInNewTab()
                    ->url(fn (Shipment $record): string => route('shipments.gate-pass.download', $record)),
                EditAction::make(),

            ]);
    }
}
