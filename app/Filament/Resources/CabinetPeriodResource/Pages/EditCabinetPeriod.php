<?php

namespace App\Filament\Resources\CabinetPeriodResource\Pages;

use App\Filament\Resources\CabinetPeriodResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCabinetPeriod extends EditRecord
{
    protected static string $resource = CabinetPeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
