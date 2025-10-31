<?php

namespace Modules\Logistics\Filament\Resources\LogisticResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Modules\Logistics\Filament\Resources\LogisticResource;

class EditLogistic extends EditRecord
{
    protected static string $resource = LogisticResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
