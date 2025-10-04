<?php

namespace App\Filament\Resources\TeachingContentResource\Pages;

use App\Filament\Resources\TeachingContentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTeachingContent extends EditRecord
{
    protected static string $resource = TeachingContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
