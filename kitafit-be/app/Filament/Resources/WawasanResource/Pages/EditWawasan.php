<?php

namespace App\Filament\Resources\WawasanResource\Pages;

use App\Filament\Resources\WawasanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWawasan extends EditRecord
{
    protected static string $resource = WawasanResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
