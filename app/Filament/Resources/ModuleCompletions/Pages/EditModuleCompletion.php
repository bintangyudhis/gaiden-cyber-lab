<?php

namespace App\Filament\Resources\ModuleCompletions\Pages;

use App\Filament\Resources\ModuleCompletions\ModuleCompletionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditModuleCompletion extends EditRecord
{
    protected static string $resource = ModuleCompletionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
