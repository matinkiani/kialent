<?php

namespace App\Filament\Resources\MaterialTransactions;

use App\Filament\Resources\MaterialTransactions\Pages\CreateMaterialTransaction;
use App\Filament\Resources\MaterialTransactions\Pages\EditMaterialTransaction;
use App\Filament\Resources\MaterialTransactions\Pages\ListMaterialTransactions;
use App\Filament\Resources\MaterialTransactions\Schemas\MaterialTransactionForm;
use App\Filament\Resources\MaterialTransactions\Tables\MaterialTransactionsTable;
use App\Models\MaterialTransaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class MaterialTransactionResource extends Resource
{
    protected static ?string $model = MaterialTransaction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected static string|UnitEnum|null $navigationGroup = 'انبار';

    protected static ?int $navigationSort = 4;

    protected static bool $hasTitleCaseModelLabel = false;

    public static function form(Schema $schema): Schema
    {
        return MaterialTransactionForm::configure($schema);
    }

    public static function getNavigationLabel(): string
    {
        return 'گردش مواد';
    }

    public static function getModelLabel(): string
    {
        return 'تراکنش مواد';
    }

    public static function getPluralModelLabel(): string
    {
        return 'گردش مواد';
    }

    public static function table(Table $table): Table
    {
        return MaterialTransactionsTable::configure($table);
    }

    public static function canEdit(Model $record): bool
    {
        return $record instanceof MaterialTransaction
            && $record->isManual()
            && parent::canEdit($record);
    }

    public static function canDelete(Model $record): bool
    {
        return $record instanceof MaterialTransaction
            && $record->isManual()
            && parent::canDelete($record);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMaterialTransactions::route('/'),
            'create' => CreateMaterialTransaction::route('/create'),
            'edit' => EditMaterialTransaction::route('/{record}/edit'),
        ];
    }
}
