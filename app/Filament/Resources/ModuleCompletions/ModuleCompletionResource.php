<?php

namespace App\Filament\Resources\ModuleCompletions;

use App\Filament\Resources\ModuleCompletions\Pages\CreateModuleCompletion;
use App\Filament\Resources\ModuleCompletions\Pages\EditModuleCompletion;
use App\Filament\Resources\ModuleCompletions\Pages\ListModuleCompletions;
use App\Filament\Resources\ModuleCompletions\Schemas\ModuleCompletionForm;
use App\Filament\Resources\ModuleCompletions\Tables\ModuleCompletionsTable;
use App\Models\ModuleCompletion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ModuleCompletionResource extends Resource
{
    protected static ?string $model = ModuleCompletion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ModuleCompletionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ModuleCompletionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListModuleCompletions::route('/'),
            'create' => CreateModuleCompletion::route('/create'),
            'edit' => EditModuleCompletion::route('/{record}/edit'),
        ];
    }
}
