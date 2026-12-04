<?php

namespace App\Filament\Resources\Formulas;

use App\Filament\Resources\Formulas\Pages\CreateFormula;
use App\Filament\Resources\Formulas\Pages\EditFormula;
use App\Filament\Resources\Formulas\Pages\ListFormulas;
use App\Filament\Resources\Formulas\Schemas\FormulaForm;
use App\Filament\Resources\Formulas\Tables\FormulasTable;
use App\Models\Formula;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class FormulaResource extends Resource
{
    protected static ?string $model = Formula::class;

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'انبار';

    protected static ?int $navigationSort = 3;

    protected static bool $hasTitleCaseModelLabel = false;

    public static function form(Schema $schema): Schema
    {
        return FormulaForm::configure($schema);
    }

    public static function getNavigationLabel(): string
    {
        return 'فرمول‌ها';
    }

    public static function getModelLabel(): string
    {
        return 'فرمول';
    }

    public static function getPluralModelLabel(): string
    {
        return 'فرمول‌ها';
    }

    public static function table(Table $table): Table
    {
        return FormulasTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFormulas::route('/'),
            'create' => CreateFormula::route('/create'),
            'edit' => EditFormula::route('/{record}/edit'),
        ];
    }
}
