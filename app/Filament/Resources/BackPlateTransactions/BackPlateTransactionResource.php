<?php

namespace App\Filament\Resources\BackPlateTransactions;

use App\Enums\BackPlateMovementType;
use App\Enums\BackPlateTransactionType;
use App\Filament\Resources\BackPlateTransactions\Pages\CreateBackPlateTransaction;
use App\Filament\Resources\BackPlateTransactions\Pages\EditBackPlateTransaction;
use App\Filament\Resources\BackPlateTransactions\Pages\ListBackPlateTransactions;
use App\Filament\Resources\BackPlateTransactions\Schemas\BackPlateTransactionForm;
use App\Filament\Resources\BackPlateTransactions\Tables\BackPlateTransactionsTable;
use App\Models\BackPlate;
use App\Models\BackPlateTransaction;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BackPlateTransactionResource extends Resource
{
    protected static ?string $model = BackPlateTransaction::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowsRightLeft;

    protected static string|UnitEnum|null $navigationGroup = 'انبار';

    protected static ?int $navigationSort = 7;

    protected static bool $hasTitleCaseModelLabel = false;

    public static function form(Schema $schema): Schema
    {
        return BackPlateTransactionForm::configure($schema);
    }

    public static function getNavigationLabel(): string
    {
        return 'ورود / خروج بک‌پلیت';
    }

    public static function getModelLabel(): string
    {
        return 'تراکنش بک‌پلیت';
    }

    public static function getPluralModelLabel(): string
    {
        return 'ورود / خروج بک‌پلیت';
    }

    public static function table(Table $table): Table
    {
        return BackPlateTransactionsTable::configure($table);
    }

    /**
     * در حالت «اصلاح انبار» عدد واردشده موجودی نهایی است؛ این متد اختلاف با
     * موجودی فعلی را به یک تراکنش ورود یا خروج تبدیل می‌کند.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function normalizeFormData(array $data, ?BackPlateTransaction $record = null): array
    {
        $reason = $data['reason'] ?? null;

        if ($reason instanceof BackPlateMovementType) {
            $reason = $reason->value;
        }

        if ($reason !== BackPlateMovementType::Adjustment->value) {
            return $data;
        }

        $backPlate = BackPlate::query()
            ->whereKey($data['back_plate_id'] ?? null)
            ->first();

        if ($backPlate === null) {
            return $data;
        }

        $currentStock = $backPlate->currentStock();

        if ($record !== null) {
            $currentStock += $record->type === BackPlateTransactionType::In
                ? -$record->quantity
                : $record->quantity;
        }

        $target = (int) ($data['quantity'] ?? 0);
        $difference = $target - $currentStock;

        $data['quantity'] = abs($difference);
        $data['type'] = $difference >= 0
            ? BackPlateTransactionType::In->value
            : BackPlateTransactionType::Out->value;

        return $data;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBackPlateTransactions::route('/'),
            'create' => CreateBackPlateTransaction::route('/create'),
            'edit' => EditBackPlateTransaction::route('/{record}/edit'),
        ];
    }
}
