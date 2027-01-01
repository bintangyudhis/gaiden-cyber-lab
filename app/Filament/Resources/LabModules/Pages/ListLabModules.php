<?php

namespace App\Filament\Resources\LabModules\Pages;

use App\Filament\Resources\LabModules\LabModuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListLabModules extends ListRecords
{
    protected static string $resource = LabModuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
