<?php

namespace App\Filament\Resources\JadwalUjians;

use App\Filament\Resources\JadwalUjians\Pages\CreateJadwalUjian;
use App\Filament\Resources\JadwalUjians\Pages\EditJadwalUjian;
use App\Filament\Resources\JadwalUjians\Pages\ListJadwalUjians;
use App\Filament\Resources\JadwalUjians\Schemas\JadwalUjianForm;
use App\Filament\Resources\JadwalUjians\Tables\JadwalUjiansTable;
use App\Models\JadwalUjian;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class JadwalUjianResource extends Resource
{
    protected static ?string $model = JadwalUjian::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static string | UnitEnum | null $navigationGroup = 'Manajemen Ujian';
    protected static ?string $recordTitleAttribute = 'judul_ujian';
    protected static ?string $pluralLabel = 'Jadwal Ujian';
    protected static ?string $navigationLabel = 'Jadwal Ujian';

    public static function form(Schema $schema): Schema
    {
        return JadwalUjianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return JadwalUjiansTable::configure($table);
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
            'index' => ListJadwalUjians::route('/'),
            'create' => CreateJadwalUjian::route('/create'),
            'edit' => EditJadwalUjian::route('/{record}/edit'),
        ];
    }
}
