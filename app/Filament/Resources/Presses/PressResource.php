<?php

namespace App\Filament\Resources\Presses;

use App\Filament\Resources\Presses\Pages\CreatePress;
use App\Filament\Resources\Presses\Pages\EditPress;
use App\Filament\Resources\Presses\Pages\ListPresses;
use App\Filament\Resources\Presses\Schemas\PressForm;
use App\Filament\Resources\Presses\Tables\PressesTable;
use App\Models\Press;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PressResource extends Resource
{
    protected static ?string $model = Press::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'اطلاعات پایه';

    protected static ?int $navigationSort = 4;

    protected static bool $hasTitleCaseModelLabel = false;

    public static function form(Schema $schema): Schema
    {
        return PressForm::configure($schema);
    }

    public static function getNavigationLabel(): string
    {
        return 'پرس‌ها';
    }

    public static function getModelLabel(): string
    {
        return 'پرس';
    }

    public static function getPluralModelLabel(): string
    {
        return 'پرس‌ها';
    }

    public static function table(Table $table): Table
    {
        return PressesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPresses::route('/'),
            'create' => CreatePress::route('/create'),
            'edit' => EditPress::route('/{record}/edit'),
        ];
    }
}
