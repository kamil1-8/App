<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Product Name')
                    ->required()
                    ->maxLength(255),

                Select::make('category')
                    ->label('Category')
                    ->options([
                        'School Uniform' => 'School Uniform',
                        'Sports Uniform' => 'Sports Uniform',
                        'Customized Clothing' => 'Customized Clothing',
                        'Repair Service' => 'Repair Service',
                        'Printing Service' => 'Printing Service',
                        'Other' => 'Other',
                    ])
                    ->searchable()
                    ->required(),

                Textarea::make('description')
                    ->label('Product Description')
                    ->rows(3)
                    ->nullable(),

                TextInput::make('price')
                    ->label('Price (₱)')
                    ->numeric()
                    ->prefix('₱')
                    ->minValue(0)
                    ->required(),

                TextInput::make('stock')
                    ->label('Available Stock')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),

                Select::make('status')
                    ->label('Product Status')
                    ->options([
                        'Available' => 'Available',
                        'Out of Stock' => 'Out of Stock',
                        'Unavailable' => 'Unavailable',
                    ])
                    ->default('Available')
                    ->required(),
            ]);
    }
}
