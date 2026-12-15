<?php

namespace App\Filament\Resources\SoalEssays\Pages;

use App\Filament\Resources\SoalEssays\SoalEssayResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSoalEssays extends ListRecords
{
    protected static string $resource = SoalEssayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
