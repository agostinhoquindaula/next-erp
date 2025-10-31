<?php

namespace Modules\Production\Resources\WorkOrderResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Production\Resources\WorkOrderResource;

class CreateWorkOrder extends CreateRecord
{
    protected static string $resource = WorkOrderResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
