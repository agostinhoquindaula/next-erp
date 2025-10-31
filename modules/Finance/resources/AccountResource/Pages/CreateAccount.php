<?php

namespace Modules\Finance\Resources\AccountResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Finance\Resources\AccountResource;

class CreateAccount extends CreateRecord
{
    protected static string $resource = AccountResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
