<?php

namespace App\Filament\Resources\MenuItems\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use App\Models\Category;

class MenuItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            Select::make('category_id')
                ->label('Food Category')
                ->options(Category::where('is_active', true)->pluck('name', 'id'))
                ->required()
                ->native(false),

            TextInput::make('name')
                ->label('Dish Name')
                ->required(),

            TextInput::make('price')
                ->numeric()
                ->prefix('₦')
                ->required(),

            Textarea::make('description')
                ->rows(3)
                ->columnSpanFull(),

            Toggle::make('is_available')
                ->label('In Stock / Available')
                ->default(true),
            ]);
    }
}
