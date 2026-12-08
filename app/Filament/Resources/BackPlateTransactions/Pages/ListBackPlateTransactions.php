<?php

namespace App\Filament\Resources\BackPlateTransactions\Pages;

use App\Filament\Resources\BackPlateTransactions\BackPlateTransactionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBackPlateTransactions extends ListRecords
{
    protected static string $resource = BackPlateTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
