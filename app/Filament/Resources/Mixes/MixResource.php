<?php

namespace App\Filament\Resources\Mixes;

use App\Filament\Resources\Mixes\Pages\CreateMix;
use App\Filament\Resources\Mixes\Pages\EditMix;
use App\Filament\Resources\Mixes\Pages\ListMixes;
use App\Filament\Resources\Mixes\Schemas\MixForm;
use App\Filament\Resources\Mixes\Tables\MixesTable;
use App\Models\Mix;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MixResource extends Resource
{
    protected static ?string $model = Mix::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCube;

    protected static string|UnitEnum|null $navigationGroup = 'انبار';

    protected static ?int $navigationSort = 2;

    protected static bool $hasTitleCaseModelLabel = false;

    public static function form(Schema $schema): Schema
    {
        return MixForm::configure($schema);
    }

    public static function getNavigationLabel(): string
    {
        return 'میکس‌ها';
    }

    public static function getModelLabel(): string
    {
        return 'میکس';
    }

    public static function getPluralModelLabel(): string
    {
        return 'میکس‌ها';
    }

    public static function table(Table $table): Table
    {
        return MixesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMixes::route('/'),
            'create' => CreateMix::route('/create'),
            'edit' => EditMix::route('/{record}/edit'),
        ];
    }
}
