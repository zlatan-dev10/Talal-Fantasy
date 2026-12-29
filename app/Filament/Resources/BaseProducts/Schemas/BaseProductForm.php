<?php

namespace App\Filament\Resources\BaseProducts\Schemas;

use App\Support\ProductSvg;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class BaseProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, callable $set, string $operation): void {
                                if ($operation === 'create' && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Select::make('category')
                            ->required()
                            ->options(ProductSvg::categories())
                            ->searchable()
                            ->native(false),
                        TextInput::make('base_price')
                            ->required()
                            ->numeric()
                            ->prefix('MAD')
                            ->minValue(0)
                            ->step(0.01),
                        Toggle::make('is_active')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->default(false),
                    ]),

                Section::make('Mockup Image')
                    ->description('Upload a mockup image OR type a manual path (e.g. images/products/tshirt-teal.png). You only need one.')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('uploaded_mockup')
                            ->label('Upload Mockup File')
                            ->image()
                            ->disk('public')
                            ->directory('products')
                            ->helperText('Uploading a file is enough — no need to type a Mockup Path.'),
                        TextInput::make('base_image')
                            ->label('Mockup Path (optional if uploading)')
                            ->maxLength(255)
                            ->placeholder('images/products/tshirt-teal.png')
                            ->requiredWithout('uploaded_mockup'),
                    ]),

                Section::make('Print Area (%)')
                    ->description('Percentage coordinates for overlaying artwork on top of the mockup image.')
                    ->columns(4)
                    ->schema([
                        TextInput::make('print_area.top')
                            ->label('Top (%)')
                            ->numeric()
                            ->required()
                            ->default(28)
                            ->minValue(0)
                            ->maxValue(100),
                        TextInput::make('print_area.left')
                            ->label('Left (%)')
                            ->numeric()
                            ->required()
                            ->default(34)
                            ->minValue(0)
                            ->maxValue(100),
                        TextInput::make('print_area.width')
                            ->label('Width (%)')
                            ->numeric()
                            ->required()
                            ->default(32)
                            ->minValue(5)
                            ->maxValue(100),
                        TextInput::make('print_area.height')
                            ->label('Height (%)')
                            ->numeric()
                            ->required()
                            ->default(34)
                            ->minValue(5)
                            ->maxValue(100),
                    ]),
            ]);
    }
}
