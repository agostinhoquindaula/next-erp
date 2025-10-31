<?php

namespace Modules\Production\Resources\BillOfMaterialResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Production\Resources\BillOfMaterialResource;

class CreateBillOfMaterial extends CreateRecord
{
    protected static string $resource = BillOfMaterialResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
