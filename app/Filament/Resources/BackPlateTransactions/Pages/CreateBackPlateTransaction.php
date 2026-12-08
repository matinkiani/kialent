<?php

namespace App\Filament\Resources\BackPlateTransactions\Pages;

use App\Filament\Resources\BackPlateTransactions\BackPlateTransactionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBackPlateTransaction extends CreateRecord
{
    protected static string $resource = BackPlateTransactionResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return BackPlateTransactionResource::normalizeFormData($data);
    }
}
