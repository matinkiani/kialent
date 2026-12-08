<?php

namespace App\Filament\Resources\BackPlateTransactions\Pages;

use App\Enums\BackPlateMovementType;
use App\Filament\Resources\BackPlateTransactions\BackPlateTransactionResource;
use App\Models\BackPlateTransaction;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBackPlateTransaction extends EditRecord
{
    protected static string $resource = BackPlateTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * در حالت اصلاح انبار، فیلد تعداد باید موجودی نهایی فعلی را نشان دهد.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        if ($this->record instanceof BackPlateTransaction
            && $this->record->reason === BackPlateMovementType::Adjustment) {
            $data['quantity'] = $this->record->backPlate->currentStock();
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        return BackPlateTransactionResource::normalizeFormData(
            $data,
            $this->record instanceof BackPlateTransaction ? $this->record : null,
        );
    }
}
