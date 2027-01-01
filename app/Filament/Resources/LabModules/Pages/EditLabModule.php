<?php

namespace App\Filament\Resources\LabModules\Pages;

use App\Filament\Resources\LabModules\LabModuleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLabModule extends EditRecord
{
    protected static string $resource = LabModuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
