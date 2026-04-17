<?php

namespace App\Filament\Resources\WawasanResource\Pages;

use App\Filament\Resources\WawasanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWawasans extends ListRecords
{
    protected static string $resource = WawasanResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
