<?php

namespace App\Filament\Resources\ProductVariants\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductVariantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Variant Details')
                    ->columns(2)
                    ->schema([
                        Select::make('base_product_id')
                            ->relationship('baseProduct', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        Select::make('size')
                            ->required()
                            ->options([
                                'S' => 'S',
                                'M' => 'M',
                                'L' => 'L',
                                'XL' => 'XL',
                                'One Size' => 'One Size',
                            ])
                            ->native(false),
                        TextInput::make('color_name')
                            ->required()
                            ->maxLength(100),
                        ColorPicker::make('color_hex')
                            ->required()
                            ->default('#27B5B0'),
                        TextInput::make('price_adjustment')
                            ->numeric()
                            ->prefix('MAD')
                            ->default(0)
                            ->step(0.01),
                        Toggle::make('is_available')
                            ->default(true),
                    ]),
            ]);
    }
}
