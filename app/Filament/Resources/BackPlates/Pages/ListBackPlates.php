<?php

namespace App\Filament\Resources\BackPlates\Pages;

use App\Filament\Resources\BackPlates\BackPlateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBackPlates extends ListRecords
{
    protected static string $resource = BackPlateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
