<?php

namespace App\Filament\Resources\Designs\Pages;

use App\Filament\Resources\Designs\DesignResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDesign extends CreateRecord
{
    protected static string $resource = DesignResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (! empty($data['uploaded_artwork'])) {
            $data['image_path'] = 'storage/' . ltrim($data['uploaded_artwork'], '/');
        }

        unset($data['uploaded_artwork']);

        return $data;
    }
}
