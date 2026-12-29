<?php

namespace App\Filament\Resources\BaseProducts\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VariantsRelationManager extends RelationManager
{
    protected static string $relationship = 'variants';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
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
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('size')
            ->columns([
                TextColumn::make('size')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('color_name')
                    ->searchable()
                    ->sortable(),
                ColorColumn::make('color_hex')
                    ->label('Swatch'),
                TextColumn::make('price_adjustment')
                    ->money('MAD')
                    ->sortable(),
                IconColumn::make('is_available')
                    ->label('Available')
                    ->boolean(),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
