<?php

namespace Modules\CRM\Filament\Resources\CRMResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Modules\CRM\Filament\Resources\CRMResource;

class ListCRMs extends ListRecords
{
    protected static string $resource = CRMResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
