<?php

namespace App\Filament\Resources\LabModules\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class LabModuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->required(),
                TextInput::make('title')
                    ->required(),
                TextInput::make('owasp_category')
                    ->required(),
                TextInput::make('difficulty')
                    ->required()
                    ->default('mudah'),
                TextInput::make('points')
                    ->required()
                    ->numeric()
                    ->default(100),
                Textarea::make('description')
                    ->required()
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
