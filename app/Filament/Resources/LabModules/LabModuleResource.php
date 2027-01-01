<?php

namespace App\Filament\Resources\LabModules;

use App\Filament\Resources\LabModules\Pages\CreateLabModule;
use App\Filament\Resources\LabModules\Pages\EditLabModule;
use App\Filament\Resources\LabModules\Pages\ListLabModules;
use App\Filament\Resources\LabModules\Schemas\LabModuleForm;
use App\Filament\Resources\LabModules\Tables\LabModulesTable;
use App\Models\LabModule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class LabModuleResource extends Resource
{
    protected static ?string $model = LabModule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return LabModuleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LabModulesTable::configure($table);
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
            'index' => ListLabModules::route('/'),
            'create' => CreateLabModule::route('/create'),
            'edit' => EditLabModule::route('/{record}/edit'),
        ];
    }
}
