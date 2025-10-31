<?php

namespace Modules\Logistics\Filament\Resources\LogisticResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Modules\Logistics\Filament\Resources\LogisticResource;

class ListLogistics extends ListRecords
{
    protected static string $resource = LogisticResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
