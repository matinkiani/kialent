<?php

namespace App\Filament\Resources\Materials\Schemas;

use App\Enums\MaterialUnit;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('مشخصات ماده')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('نام ماده')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        Select::make('unit')
                            ->label('واحد')
                            ->options(MaterialUnit::class)
                            ->required()
                            ->default(MaterialUnit::Kilogram),

                        Toggle::make('is_active')
                            ->label('فعال')
                            ->default(true),

                        Textarea::make('notes')
                            ->label('یادداشت')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
