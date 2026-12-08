<?php

namespace App\Filament\Resources\Presses\Tables;

use App\Models\Press;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class PressesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('نام پرس')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('transactions_count')
                    ->label('تعداد تراکنش')
                    ->counts('transactions')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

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
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->visible(fn (Press $record): bool => $record->transactions()->doesntExist()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (Collection $records, DeleteBulkAction $action): void {
                            $hasTransactions = Press::query()
                                ->whereKey($records->pluck('id'))
                                ->has('transactions')
                                ->exists();

                            if ($hasTransactions) {
                                Notification::make()
                                    ->title('پرس‌های دارای تراکنش قابل حذف نیستند.')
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
