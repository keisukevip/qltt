<?php

namespace App\Filament\Resources\CenterRequestResource\Pages;

use App\Filament\Resources\CenterRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCenterRequests extends ListRecords
{
    protected static string $resource = CenterRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create from admin; requests come from public form
        ];
    }
}
