<?php

namespace App\Filament\Resources\CabinetPeriodResource\Pages;

use App\Filament\Resources\CabinetPeriodResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCabinetPeriods extends ListRecords
{
    protected static string $resource = CabinetPeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
