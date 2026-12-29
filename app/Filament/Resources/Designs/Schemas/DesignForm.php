<?php

namespace App\Filament\Resources\Designs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DesignForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Artwork Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('artist_name')
                            ->required()
                            ->default('TALAL Fantasy')
                            ->maxLength(255),
                        FileUpload::make('uploaded_artwork')
                            ->label('Upload Artwork')
                            ->image()
                            ->disk('public')
                            ->directory('designs')
                            ->maxSize(5120)
                            ->helperText('PNG/JPG up to 5MB. Uploading a file is enough — no need to type Image Path.'),
                        TextInput::make('image_path')
                            ->label('Image Path (optional if uploading)')
                            ->maxLength(255)
                            ->placeholder('images/designs/crimson-ronin.png')
                            ->requiredWithout('uploaded_artwork'),
                        Toggle::make('is_public')
                            ->label('Public Gallery')
                            ->default(true),
                        Toggle::make('approved')
                            ->label('Approved')
                            ->default(true),
                    ]),
            ]);
    }
}
