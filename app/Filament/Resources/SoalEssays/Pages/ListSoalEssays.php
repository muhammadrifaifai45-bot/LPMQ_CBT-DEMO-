<?php

namespace App\Filament\Resources\SoalEssays\Pages;

use App\Filament\Resources\SoalEssays\SoalEssayResource;
use App\Models\SoalEssay;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListSoalEssays extends ListRecords
{
    protected static string $resource = SoalEssayResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'bank_soal' => Tab::make('Bank Soal Essay')
                ->icon('heroicon-o-document-text')
                ->badge(fn () => SoalEssay::whereNull('peserta_id')->count())
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNull('peserta_id')),

            'jawaban_peserta' => Tab::make('Cek Jawaban Essay')
                ->icon('heroicon-o-clipboard-document-check')
                ->badge(fn () => SoalEssay::whereNotNull('peserta_id')->whereNull('is_benar')->count())
                ->badgeColor('warning')
                ->modifyQueryUsing(fn (Builder $query) => $query->whereNotNull('peserta_id')),
        ];
    }
}
