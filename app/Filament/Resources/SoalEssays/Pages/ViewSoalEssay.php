<?php

namespace App\Filament\Resources\SoalEssays\Pages;

use App\Filament\Resources\SoalEssays\SoalEssayResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSoalEssay extends ViewRecord
{
    protected static string $resource = SoalEssayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
