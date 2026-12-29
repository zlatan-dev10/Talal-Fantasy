<?php

namespace App\Filament\Resources\ProductVariants\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductVariantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('baseProduct.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('size')
                    ->badge()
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
            ->filters([
                SelectFilter::make('base_product_id')
                    ->label('Product')
                    ->relationship('baseProduct', 'name'),
                SelectFilter::make('size')
                    ->options([
                        'S' => 'S',
                        'M' => 'M',
                        'L' => 'L',
                        'XL' => 'XL',
                        'One Size' => 'One Size',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
