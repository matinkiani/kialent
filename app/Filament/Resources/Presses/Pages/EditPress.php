<?php

namespace App\Filament\Resources\Presses\Pages;

use App\Filament\Resources\Presses\PressResource;
use App\Models\Press;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPress extends EditRecord
{
    protected static string $resource = PressResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->visible(fn (Press $record): bool => $record->transactions()->doesntExist()),
        ];
    }
}
