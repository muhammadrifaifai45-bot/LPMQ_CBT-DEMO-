<?php

namespace App\Filament\Resources\SoalEssays;

use App\Filament\Resources\SoalEssays\Pages\CreateSoalEssay;
use App\Filament\Resources\SoalEssays\Pages\EditSoalEssay;
use App\Filament\Resources\SoalEssays\Pages\ListSoalEssays;
use App\Filament\Resources\SoalEssays\Pages\ViewSoalEssay;
use App\Filament\Resources\SoalEssays\Schemas\SoalEssayForm;
use App\Filament\Resources\SoalEssays\Schemas\SoalEssayInfolist;
use App\Filament\Resources\SoalEssays\Tables\SoalEssaysTable;
use App\Models\SoalEssay;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SoalEssayResource extends Resource
{
    protected static ?string $model = SoalEssay::class;

   protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Soal & Jawaban Essay';

    protected static ?string $pluralModelLabel = 'Soal & Jawaban Essay';
    protected static string | UnitEnum | null $navigationGroup = 'Manajemen Soal';


    protected static ?string $recordTitleAttribute = 'pertanyaan';

    public static function form(Schema $schema): Schema
    {
        return SoalEssayForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return SoalEssayInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SoalEssaysTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSoalEssays::route('/'),
            'create' => CreateSoalEssay::route('/create'),
            'view' => ViewSoalEssay::route('/{record}'),
            'edit' => EditSoalEssay::route('/{record}/edit'),
        ];
    }
}
