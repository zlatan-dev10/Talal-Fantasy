<?php

namespace App\Filament\Resources\BaseProducts\Pages;

use App\Filament\Resources\BaseProducts\BaseProductResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBaseProduct extends CreateRecord
{
    protected static string $resource = BaseProductResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (! empty($data['uploaded_mockup'])) {
            $data['base_image'] = 'storage/' . ltrim($data['uploaded_mockup'], '/');
        }

        unset($data['uploaded_mockup']);

        return $data;
    }
}
