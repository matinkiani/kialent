<?php

namespace App\Filament\Resources\BackPlateTransactions\Schemas;

use App\Enums\BackPlateMovementType;
use App\Models\BackPlate;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class BackPlateTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('ثبت گردش بک‌پلیت')
                    ->columns(2)
                    ->schema([
                        Select::make('back_plate_id')
                            ->label('بک‌پلیت')
                            ->relationship(
                                name: 'backPlate',
                                titleAttribute: 'id',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->with('product'),
                            )
                            ->getOptionLabelFromRecordUsing(fn (BackPlate $record): string => $record->display_name)
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (Set $set, Get $get): void {
                                self::syncWeightFromQuantity($set, $get);
                            })
                            ->required(),

                        Placeholder::make('current_stock')
                            ->label('موجودی فعلی')
                            ->content(function (Get $get): string {
                                $backPlateId = $get('back_plate_id');

                                if (! is_numeric($backPlateId)) {
                                    return '—';
                                }

                                $backPlate = BackPlate::query()->find($backPlateId);

                                return $backPlate === null
                                    ? '—'
                                    : number_format($backPlate->currentStock());
                            }),

                        Placeholder::make('unit_weight')
                            ->label('وزن هر عدد')
                            ->content(function (Get $get): string {
                                $unitWeight = self::unitWeightGrams($get);

                                return $unitWeight > 0
                                    ? number_format($unitWeight, 2).' گرم'
                                    : '—';
                            }),

                        Select::make('reason')
                            ->label('نوع گردش')
                            ->options(BackPlateMovementType::class)
                            ->required()
                            ->default(BackPlateMovementType::Purchase)
                            ->live()
                            ->afterStateUpdated(function (Set $set, Get $get): void {
                                self::syncWeightFromQuantity($set, $get);
                            }),

                        TextInput::make('quantity')
                            ->label(fn (Get $get): string => $get('reason') === BackPlateMovementType::Adjustment
                                ? 'موجودی نهایی (شمارش انبار)'
                                : 'تعداد')
                            ->helperText(function (Get $get): string {
                                if ($get('reason') === BackPlateMovementType::Adjustment) {
                                    return 'عددی که در انبار می‌بینید را وارد کنید؛ اختلاف با موجودی فعلی خودکار محاسبه می‌شود.';
                                }

                                return 'با تغییر تعداد، وزن کل خودکار محاسبه می‌شود.';
                            })
                            ->numeric()
                            ->integer()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                self::syncWeightFromQuantity($set, $get, $state);
                            })
                            ->rule(fn (Get $get): string => $get('reason') === BackPlateMovementType::Adjustment ? 'min:0' : 'min:1')
                            ->required(),

                        TextInput::make('total_weight_kg')
                            ->label('وزن کل (کیلوگرم)')
                            ->helperText(fn (Get $get): string => $get('reason') === BackPlateMovementType::Adjustment
                                ? 'وزن کل این گردش (اختیاری).'
                                : 'اگر وزن را تغییر دهی، تعداد بر اساس وزن هر عدد محاسبه می‌شود.')
                            ->numeric()
                            ->step(0.001)
                            ->minValue(0.001)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, Get $get, $state): void {
                                self::syncQuantityFromWeight($set, $get, $state);
                            })
                            ->required(fn (Get $get): bool => $get('reason') === BackPlateMovementType::OrderOut),

                        DatePicker::make('occurred_at')
                            ->label('تاریخ')
                            ->jalali()
                            ->closeOnDateSelection()
                            ->hasToday()
                            ->default(now())
                            ->required(),

                        Select::make('order_id')
                            ->label('سفارش')
                            ->relationship('order', 'order_number')
                            ->searchable()
                            ->preload()
                            ->required(fn (Get $get): bool => $get('reason') === BackPlateMovementType::OrderOut)
                            ->visible(fn (Get $get): bool => $get('reason') === BackPlateMovementType::OrderOut),

                        Select::make('press_id')
                            ->label('پرس')
                            ->relationship('press', 'name')
                            ->searchable()
                            ->preload()
                            ->required(fn (Get $get): bool => $get('reason') === BackPlateMovementType::OrderOut)
                            ->visible(fn (Get $get): bool => $get('reason') === BackPlateMovementType::OrderOut)
                            ->createOptionForm([
                                TextInput::make('name')
                                    ->label('نام پرس')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true),
                            ]),

                        Select::make('operator_id')
                            ->label('پرس‌کار')
                            ->relationship(
                                name: 'operator',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->whereHas(
                                    'roles',
                                    fn (Builder $query): Builder => $query->where('name', User::PRESS_OPERATOR_ROLE),
                                ),
                            )
                            ->searchable()
                            ->preload()
                            ->required(fn (Get $get): bool => $get('reason') === BackPlateMovementType::OrderOut)
                            ->visible(fn (Get $get): bool => $get('reason') === BackPlateMovementType::OrderOut),

                        Textarea::make('notes')
                            ->label('توضیحات')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private static function unitWeightGrams(Get $get): float
    {
        $backPlateId = $get('back_plate_id');

        if (! is_numeric($backPlateId)) {
            return 0.0;
        }

        return (float) (BackPlate::query()
            ->whereKey($backPlateId)
            ->value('unit_weight_grams') ?? 0);
    }

    private static function syncWeightFromQuantity(Set $set, Get $get, mixed $quantity = null): void
    {
        if ($get('reason') === BackPlateMovementType::Adjustment) {
            return;
        }

        $quantity ??= $get('quantity');

        if (! is_numeric($quantity)) {
            return;
        }

        $unitWeight = self::unitWeightGrams($get);

        if ($unitWeight <= 0) {
            return;
        }

        $totalWeight = ((int) $quantity) * $unitWeight / 1000;

        $set('total_weight_kg', number_format($totalWeight, 3, '.', ''));
    }

    private static function syncQuantityFromWeight(Set $set, Get $get, mixed $weight): void
    {
        if ($get('reason') === BackPlateMovementType::Adjustment || ! is_numeric($weight)) {
            return;
        }

        $unitWeight = self::unitWeightGrams($get);

        if ($unitWeight <= 0) {
            return;
        }

        $quantity = (int) round(((float) $weight) * 1000 / $unitWeight);

        $set('quantity', $quantity > 0 ? $quantity : 1);
    }
}
