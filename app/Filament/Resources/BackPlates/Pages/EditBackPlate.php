<?php

namespace App\Filament\Resources\BackPlates\Pages;

use App\Filament\Resources\BackPlates\BackPlateResource;
use App\Models\BackPlate;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBackPlate extends EditRecord
{
    protected static string $resource = BackPlateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn (BackPlate $record): bool => $record->transactions()->doesntExist()),
        ];
    }
}
