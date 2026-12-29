<?php

namespace App\Filament\Resources\Designs\Pages;

use App\Filament\Resources\Designs\DesignResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDesign extends EditRecord
{
    protected static string $resource = DesignResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! empty($data['uploaded_artwork'])) {
            $data['image_path'] = 'storage/' . ltrim($data['uploaded_artwork'], '/');
        }

        unset($data['uploaded_artwork']);

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
