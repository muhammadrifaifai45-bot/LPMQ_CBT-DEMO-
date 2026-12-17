<?php

namespace App\Filament\Resources\Soals;

use App\Filament\Resources\Soals\Pages\CreateSoal;
use App\Filament\Resources\Soals\Pages\EditSoal;
use App\Filament\Resources\Soals\Pages\ListSoals;
use App\Filament\Resources\Soals\Schemas\SoalForm;
use App\Filament\Resources\Soals\Tables\SoalsTable;
use App\Models\Soal;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Override;
use UnitEnum;

class SoalResource extends Resource
{
    protected static ?string $model = Soal::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-book-open';
    protected static string | UnitEnum | null $navigationGroup = 'Manajemen Soal';

    protected static ?string $recordTitleAttribute = 'pertanyaan';
    #[Override]
    public static function hasRecordTitle(): bool
    {
        return true;
    }
    #[Override]

    public static function getRecordTitle(?Model $record): string|Htmlable|null
    {
        if (! $record?->pertanyaan) {
            return "Soal #{$record?->id}";
        }

        $teksSoal = Str::limit(strip_tags($record->pertanyaan), 50);

        return "Soal : {$teksSoal}";
    }
    protected static ?string $pluralLabel = 'Bank Soal';
    protected static ?string $navigationLabel = 'Bank Soal';

    public static function form(Schema $schema): Schema
    {
        return SoalForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SoalsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function canEdit(Model $record): bool
    {
        return is_null($record->used_in_jadwal_id);
    }

    public static function canDelete(Model $record): bool
    {
        return is_null($record->used_in_jadwal_id);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSoals::route('/'),
            'create' => CreateSoal::route('/create'),
            'edit' => EditSoal::route('/{record}/edit'),
        ];
    }
}
