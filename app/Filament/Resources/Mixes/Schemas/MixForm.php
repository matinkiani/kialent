<?php

namespace App\Filament\Resources\Mixes\Schemas;

use App\Models\Formula;
use App\Models\FormulaItem;
use App\Models\Material;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class MixForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('اطلاعات میکس')
                    ->columns(2)
                    ->schema([
                        DatePicker::make('mixed_at')
                            ->label('تاریخ میکس')
                            ->jalali()
                            ->closeOnDateSelection()
                            ->hasToday()
                            ->default(now())
                            ->required(),

                        TextInput::make('operator_name')
                            ->label('مسئول میکس')
                            ->maxLength(255),

                        Textarea::make('notes')
                            ->label('یادداشت')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),

                Section::make('مواد مصرفی')
                    ->schema([
                        Select::make('formula_id')
                            ->label('فرمول (اختیاری)')
                            ->options(fn (): array => Formula::query()
                                ->where('is_active', true)
                                ->orderBy('name')
                                ->pluck('name', 'id')
                                ->all())
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (Set $set, ?string $state): void {
                                if (blank($state)) {
                                    return;
                                }

                                $formula = Formula::query()->with('items')->find($state);

                                if ($formula === null) {
                                    return;
                                }

                                $items = $formula->items
                                    ->mapWithKeys(fn (FormulaItem $item): array => [
                                        (string) str()->uuid() => [
                                            'material_id' => $item->material_id,
                                            'quantity' => $item->quantity,
                                        ],
                                    ])
                                    ->all();

                                $set('transactions', $items);
                            })
                            ->dehydrated(false)
                            ->helperText('با انتخاب فرمول، ردیف‌ها خودکار پر می‌شوند و بعد می‌توانی مقادیر را آزادانه تغییر دهی.')
                            ->visibleOn('create')
                            ->columnSpanFull(),

                        Repeater::make('transactions')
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
