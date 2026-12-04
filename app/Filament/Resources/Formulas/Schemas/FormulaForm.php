<?php

namespace App\Filament\Resources\Formulas\Schemas;

use App\Models\Material;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class FormulaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('مشخصات فرمول')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('نام فرمول')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        Toggle::make('is_active')
                            ->label('فعال')
                            ->default(true),

                        Textarea::make('description')
                            ->label('توضیحات')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('مواد فرمول')
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->label('اقلام')
                            ->addActionLabel('افزودن ماده')
                            ->defaultItems(1)
                            ->minItems(1)
                            ->columns(2)
                            ->schema([
                                Select::make('material_id')
                                    ->label('ماده')
                                    ->relationship('material', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required(),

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
                            ])
                            ->itemLabel(function (array $state): ?string {
                                $materialId = $state['material_id'] ?? null;

                                if (! is_numeric($materialId)) {
                                    return null;
                                }

                                return Material::query()
                                    ->whereKey($materialId)
                                    ->value('name');
                            })
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
