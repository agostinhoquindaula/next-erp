<?php

namespace Modules\Purchasing\Filament\Resources\PurchasingResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Modules\Purchasing\Filament\Resources\PurchasingResource;

class EditPurchasing extends EditRecord
{
    protected static string $resource = PurchasingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
