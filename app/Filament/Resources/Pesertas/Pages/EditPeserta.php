<?php

namespace App\Filament\Resources\Pesertas\Pages;

use App\Filament\Resources\Pesertas\PesertaResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\Action;

class EditPeserta extends EditRecord
{
    protected static string $resource = PesertaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('cetakKartu')
            ->label('Cetak Kartu peserta ujian')
            ->icon('heroicon-o-printer')
            ->color('info')
            ->url(fn() => route('peserta.cetak-kartu', ['id' => $this->record->id]))
            ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
