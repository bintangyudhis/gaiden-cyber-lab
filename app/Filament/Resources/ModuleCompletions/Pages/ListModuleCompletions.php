<?php

namespace App\Filament\Resources\ModuleCompletions\Pages;

use App\Filament\Resources\ModuleCompletions\ModuleCompletionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListModuleCompletions extends ListRecords
{
    protected static string $resource = ModuleCompletionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
