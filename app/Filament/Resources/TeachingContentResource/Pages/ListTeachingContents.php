<?php

namespace App\Filament\Resources\TeachingContentResource\Pages;

use App\Filament\Resources\TeachingContentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTeachingContents extends ListRecords
{
    protected static string $resource = TeachingContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
