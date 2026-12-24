<?php

namespace App\Filament\Resources\Karyas\Pages;

use App\Filament\Resources\Karyas\KaryaResource;
use Filament\Resources\Pages\EditRecord;

class EditKarya extends EditRecord
{
    protected static string $resource = KaryaResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return KaryaResource::prepareMediaLinks($data);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return KaryaResource::mergeMediaLinks($data);
    }
}
