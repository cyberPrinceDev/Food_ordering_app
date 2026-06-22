<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
                TextInput::make('name')
                    ->label('Category')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $state, callable $set) => $set('slug', Str::slug($state))),
                
                TextInput::make('slug')
                    ->disabled()
                    ->dehydrated()
                    ->required(),

                Toggle::make('is_active')
                    ->label('visible on App')
                    ->default(true)
            ]);
    }
}
