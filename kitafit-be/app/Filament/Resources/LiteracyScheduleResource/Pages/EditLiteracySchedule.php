<?php

namespace App\Filament\Resources\LiteracyScheduleResource\Pages;

use App\Filament\Resources\LiteracyScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLiteracySchedule extends EditRecord
{
    protected static string $resource = LiteracyScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
