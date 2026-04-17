<?php

namespace App\Filament\Resources\LiteracyScheduleResource\Pages;

use App\Filament\Resources\LiteracyScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLiteracySchedules extends ListRecords
{
    protected static string $resource = LiteracyScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
