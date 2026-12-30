<?php

namespace App\Filament\Resources\JadwalUjians\Pages;

use App\Filament\Resources\JadwalUjians\JadwalUjianResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJadwalUjian extends CreateRecord
{
    protected static string $resource = JadwalUjianResource::class;

    protected function getRedirectUrl(): string
{
    return $this->getResource()::getUrl('index');
}
}
