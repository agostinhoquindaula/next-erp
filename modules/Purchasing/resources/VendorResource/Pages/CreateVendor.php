<?php

namespace Modules\Purchasing\Resources\VendorResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Purchasing\Resources\VendorResource;

class CreateVendor extends CreateRecord
{
    protected static string $resource = VendorResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
