<?php

namespace App\Filament\Resources\KategoriSoals\Pages;

use App\Filament\Resources\KategoriSoals\KategoriSoalResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditKategoriSoal extends EditRecord
{
    protected static string $resource = KategoriSoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
