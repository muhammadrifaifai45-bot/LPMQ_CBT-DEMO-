<?php

namespace App\Filament\Resources\SoalEssays\Pages;

use App\Filament\Resources\SoalEssays\SoalEssayResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSoalEssay extends EditRecord
{
    protected static string $resource = SoalEssayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
