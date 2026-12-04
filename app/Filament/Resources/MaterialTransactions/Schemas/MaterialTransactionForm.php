<?php

namespace App\Filament\Resources\MaterialTransactions\Schemas;

use App\Enums\MaterialTransactionType;
use App\Models\Material;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class MaterialTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('ثبت گردش مواد')
                    ->columns(2)
                    ->schema([
                        Select::make('material_id')
                            ->label('ماده')
                            ->relationship('material', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('type')
                            ->label('نوع')
                            ->options(MaterialTransactionType::class)
                            ->required()
                            ->default(MaterialTransactionType::In),

                        TextInput::make('quantity')
                            ->label('مقدار')
                            ->numeric()
                            ->type('text')
                            ->step(0.001)
                            ->minValue(0.001)
                            ->required()
                            ->suffix(function (Get $get): ?string {
                                $materialId = $get('material_id');

                                if (! is_numeric($materialId)) {
                                    return null;
                                }

                                return Material::query()
                                    ->whereKey($materialId)
                                    ->first()
                                    ?->unit
                                    ->getLabel();
                            }),

                        DatePicker::make('occurred_at')
                            ->label('تاریخ')
                            ->jalali()
                            ->closeOnDateSelection()
                            ->hasToday()
                            ->default(now())
                            ->required(),

                        TextInput::make('reason')
                            ->label('دلیل / مرجع')
                            ->maxLength(255)
                            ->placeholder('مثلاً موجودی اولیه، خرید یا مصرف چسب'),

                        Textarea::make('notes')
                            ->label('توضیحات')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
