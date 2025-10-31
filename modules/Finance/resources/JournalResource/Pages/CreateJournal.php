<?php

namespace Modules\Finance\Resources\JournalResource\Pages;

use Filament\Resources\Pages\CreateRecord;
use Modules\Finance\Resources\JournalResource;

class CreateJournal extends CreateRecord
{
    protected static string $resource = JournalResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = auth()->id();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
