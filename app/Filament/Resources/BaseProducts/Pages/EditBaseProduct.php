<?php

namespace App\Filament\Resources\BaseProducts\Pages;

use App\Filament\Resources\BaseProducts\BaseProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBaseProduct extends EditRecord
{
    protected static string $resource = BaseProductResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! empty($data['uploaded_mockup'])) {
            $data['base_image'] = 'storage/' . ltrim($data['uploaded_mockup'], '/');
        }

        unset($data['uploaded_mockup']);

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
