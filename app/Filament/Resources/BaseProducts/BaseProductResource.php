<?php

namespace App\Filament\Resources\BaseProducts;

use App\Filament\Resources\BaseProducts\Pages\CreateBaseProduct;
use App\Filament\Resources\BaseProducts\Pages\EditBaseProduct;
use App\Filament\Resources\BaseProducts\Pages\ListBaseProducts;
use App\Filament\Resources\BaseProducts\RelationManagers\VariantsRelationManager;
use App\Filament\Resources\BaseProducts\Schemas\BaseProductForm;
use App\Filament\Resources\BaseProducts\Tables\BaseProductsTable;
use App\Models\BaseProduct;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BaseProductResource extends Resource
{
    protected static ?string $model = BaseProduct::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return BaseProductForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BaseProductsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            VariantsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBaseProducts::route('/'),
            'create' => CreateBaseProduct::route('/create'),
            'edit' => EditBaseProduct::route('/{record}/edit'),
        ];
    }
}
