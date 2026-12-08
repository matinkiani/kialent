<?php

namespace App\Filament\Resources\BackPlates\Schemas;

use App\Enums\BackPlatePadType;
use App\Enums\BackPlateProductionMethod;
use App\Enums\BackPlateThickness;
use App\Models\BackPlate;
use App\Models\Product;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class BackPlateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('مشخصات بک‌پلیت')
                    ->columns(2)
                    ->schema([
                        Select::make('product_id')
                            ->label('محصول')
                            ->relationship('product', 'name')
                            ->getOptionLabelFromRecordUsing(fn (Product $record): string => trim(
                                ($record->technical_code ? $record->technical_code.' ' : '').$record->name,
                            ))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->rule(function (Get $get, ?BackPlate $record): Unique {
                                return Rule::unique('back_plates', 'product_id')
                                    ->where('pad_type', $get('pad_type'))
                                    ->where('has_special_shim_notch', (bool) $get('has_special_shim_notch'))
                                    ->where('thickness', $get('thickness'))
                                    ->where('production_method', $get('production_method'))
                                    ->ignore($record?->getKey());
                            }),

                        Select::make('pad_type')
                            ->label('نوع لنت')
                            ->options(BackPlatePadType::class)
                            ->required()
                            ->default(BackPlatePadType::Simple),

                        Select::make('thickness')
                            ->label('ضخامت')
                            ->options(BackPlateThickness::class)
                            ->required()
                            ->default(BackPlateThickness::Four),

                        Select::make('production_method')
                            ->label('روش ساخت')
                            ->options(BackPlateProductionMethod::class)
                            ->required()
                            ->default(BackPlateProductionMethod::Press),

                        Toggle::make('has_special_shim_notch')
                            ->label('نک مخصوص شیم دارد')
                            ->default(false),

                        Toggle::make('is_active')
                            ->label('فعال')
                            ->default(true),

                        TextInput::make('low_stock_threshold')
                            ->label('آستانه هشدار کمبود')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->helperText('اگر موجودی از این عدد کمتر یا مساوی شود، در ویجت‌های هشدار نمایش داده می‌شود.'),

                        TextInput::make('unit_weight_grams')
                            ->label('وزن هر عدد (گرم)')
                            ->numeric()
                            ->step(0.01)
                            ->minValue(0)
                            ->suffix('گرم')
                            ->helperText('برای محاسبه خودکار وزن کل در خروج سفارش استفاده می‌شود.'),

                        Textarea::make('notes')
                            ->label('یادداشت')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
