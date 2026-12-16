<?php

namespace App\Filament\Resources\HasilUjians;

use App\Filament\Resources\HasilUjians\Pages\CreateHasilUjian;
use App\Filament\Resources\HasilUjians\Pages\EditHasilUjian;
use App\Filament\Resources\HasilUjians\Pages\ListHasilUjians;
use App\Filament\Resources\HasilUjians\Schemas\HasilUjianForm;
use App\Filament\Resources\HasilUjians\Tables\HasilUjiansTable;
use App\Models\HasilUjian;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Support\Htmlable;
use Override;
use UnitEnum;

class HasilUjianResource extends Resource
{
    protected static ?string $model = HasilUjian::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $recordTitleAttribute = 'id';
    protected static string | UnitEnum | null $navigationGroup = 'Manajemen Ujian';

    #[Override]
    public static function hasRecordTitle(): bool
    {
        return true;
    }
    #[Override]
    public static function getRecordTitle(?Model $record): string|Htmlable|null
    {
        return $record?->peserta?->nama ?? "Hasil Ujian #{$record?->id}";
    }
    protected static ?string $pluralLabel = 'Hasil Ujian';
    protected static ?string $modelLabel = 'Hasil Ujian';
    protected static ?string $navigationLabel = 'Hasil Ujian';

    public static function form(Schema $schema): Schema
    {
        return HasilUjianForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return HasilUjiansTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    #[Override]
    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHasilUjians::route('/'),
            'create' => CreateHasilUjian::route('/create'),
            'edit' => EditHasilUjian::route('/{record}/edit'),
        ];
    }
}
