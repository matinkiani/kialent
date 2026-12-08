<?php

namespace App\Filament\Resources\BackPlates;

use App\Filament\Resources\BackPlates\Pages\CreateBackPlate;
use App\Filament\Resources\BackPlates\Pages\EditBackPlate;
use App\Filament\Resources\BackPlates\Pages\ListBackPlates;
use App\Filament\Resources\BackPlates\Schemas\BackPlateForm;
use App\Filament\Resources\BackPlates\Tables\BackPlatesTable;
use App\Models\BackPlate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class BackPlateResource extends Resource
{
    protected static ?string $model = BackPlate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|UnitEnum|null $navigationGroup = 'انبار';

    protected static ?int $navigationSort = 6;

    protected static bool $hasTitleCaseModelLabel = false;

    public static function form(Schema $schema): Schema
    {
        return BackPlateForm::configure($schema);
    }

    public static function getNavigationLabel(): string
    {
        return 'بک‌پلیت‌ها';
    }

    public static function getModelLabel(): string
    {
        return 'بک‌پلیت';
    }

    public static function getPluralModelLabel(): string
    {
        return 'بک‌پلیت‌ها';
    }

    public static function getRecordTitle(?Model $record): string
    {
        return $record instanceof BackPlate ? $record->display_name : (string) $record?->getKey();
    }

    public static function table(Table $table): Table
    {
        return BackPlatesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBackPlates::route('/'),
            'create' => CreateBackPlate::route('/create'),
            'edit' => EditBackPlate::route('/{record}/edit'),
        ];
    }
}
