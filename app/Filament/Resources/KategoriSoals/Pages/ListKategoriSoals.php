<?php

namespace App\Filament\Resources\KategoriSoals\Pages;

use App\Filament\Resources\KategoriSoals\KategoriSoalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListKategoriSoals extends ListRecords
{
    protected static string $resource = KategoriSoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
