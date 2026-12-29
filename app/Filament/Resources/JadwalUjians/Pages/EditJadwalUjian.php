<?php

namespace App\Filament\Resources\JadwalUjians\Pages;

use App\Filament\Resources\JadwalUjians\JadwalUjianResource;
use App\Models\Soal;
use App\Models\SoalEssay;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditJadwalUjian extends EditRecord
{
    protected static string $resource = JadwalUjianResource::class;

    protected bool $KoutabelumTerpenuhi = false;

    protected function mutateFormDataBeforeSave(array $data): array
    {

        $jumlah_input_soal_baru = (int) ($data['jumlah_soal'] ?? 0);
        $jumlah_soal_pg_terpasang = Soal::where('used_in_jadwal_id', $this->record->id)->count();
        $jumlah_soal_essay_terpasang = SoalEssay::whereNull('peserta_id')
        ->where('used_in_jadwal_id', $this->record->id)
        ->count();

        $totalsoalterpasang = $jumlah_soal_pg_terpasang + $jumlah_soal_essay_terpasang;

        if($jumlah_input_soal_baru > 0 && $totalsoalterpasang < $jumlah_input_soal_baru){
            $data['is_active'] = false;

            $this->KoutabelumTerpenuhi = true;
        }

        return $data;
    }

    protected function getSavedNotification(): ?Notification
    {
        if($this->KoutabelumTerpenuhi){
            return Notification::make()
            ->warning()
            ->title('Perubahan Jumlah soal berhasil tersimpan harap kelola soal kembali sesuai dengan jumlah baru yang di inginkan');
        }
        return parent::getSavedNotification();
    }

    protected function getHeaderActions(): array
    {
        
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): ?string
    {
        return JadwalUjianResource::getUrl('index');
    }
}