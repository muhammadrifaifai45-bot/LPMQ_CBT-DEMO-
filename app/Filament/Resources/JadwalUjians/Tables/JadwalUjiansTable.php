<?php

namespace App\Filament\Resources\JadwalUjians\Tables;

use App\Models\JadwalUjian;
use App\Models\Kategori;
use App\Models\Soal;
use App\Models\SoalEssay;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class JadwalUjiansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn(Builder $query): Builder => $query
                ->withCount([
                    'soalsTerpilih',
                    'soalEssayTerpilih',
                ])
                ->withExists('hasilUjians'))
            ->columns([
                TextColumn::make('id')
                    ->label('No.')
                    ->rowIndex(),

                TextColumn::make('judul_ujian')
                    ->label('Nama Ujian')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('tanggal_ujian')
                    ->label('Tanggal')
                    ->date('d F Y')
                    ->sortable(),

                TextColumn::make('waktu_mulai')
                    ->label('Waktu')
                    ->time('H:i'),

                TextColumn::make('durasi')
                    ->label('Durasi')
                    ->suffix(' Menit'),

                TextColumn::make('kode_akses')
                    ->label('Kode Akses')
                    ->copyable(),

                TextColumn::make('jumlah_soal')
                    ->label('Jumlah Soal')
                    ->suffix(' Soal'),

                TextColumn::make('passing_grade')
                    ->label('Passing Grade')
                    ->suffix('%'),

                TextColumn::make('soal_terpasang')
                    ->label('Soal')
                    ->badge()
                    ->state(function ($record): string {
                        $pg = (int) ($record->soals_terpilih_count ?? 0);
                        $essay = (int) ($record->soal_essay_terpilih_count ?? 0);
                        $total = $pg + $essay;
                        $max = (int) ($record->jumlah_soal ?? 0);

                        return $max > 0
                            ? "{$pg} PG + {$essay} Essay ({$total}/{$max})"
                            : "{$pg} PG + {$essay} Essay ({$total})";
                    })
                    ->color(function ($record): string {
                        $total = (int) ($record->soals_terpilih_count ?? 0)
                            + (int) ($record->soal_essay_terpilih_count ?? 0);

                        return match (true) {
                            self::isSoalLengkap($record) => 'success',
                            $total > 0 => 'warning',
                            default => 'gray',
                        };
                    }),

                ToggleColumn::make('is_active')
                    ->label('Aktif')
                    ->updateStateUsing(function($record, $state){
                        if($state){
                            $targetJumlahsoal = (int) ($record->jumlah_soal ?? 0);
                            $jumlahpg = Soal::where('used_in_jadwal_id', $record->id)->count();

                            $jumlahessay = SoalEssay::whereNull('peserta_id')
                            ->where('used_in_jadwal_id', $record->id)
                            ->count();

                            $totalterpasang = $jumlahpg + $jumlahessay;

                            if($targetJumlahsoal > 0 && $totalterpasang < $targetJumlahsoal){
                                Notification::make()
                                ->danger()
                                ->title('Soal Ujian pada jadwal ujian ini belum terpenuhi, Harap masuki soal sesuai dengan kriteria soal yang di butuhkan ')
                                ->send();

                                $record->update(['is_active' => false]);

                                return false;
                            }
                        }

                        $record->update(['is_active' => (bool) $state]);
                        return (bool) $state;

                    }),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),

                // Action/button untuk mengkelola soal mana yang akan dipakai
                Action::make('kelolaSoal')
                    ->label(fn($record): string => self::isSoalLengkap($record) ? 'Kelola / Edit Soal' : 'Kelola Soal')
                    ->icon(fn($record): string => self::isSoalLengkap($record)
                        ? 'heroicon-o-pencil-square'
                        : 'heroicon-o-clipboard-document-check')
                    ->color(fn($record): string => self::isSoalLengkap($record) ? 'success' : 'primary')
                    ->modalHeading(fn($record): string => (
                        self::isSoalLengkap($record)
                        ? 'Daftar / Kelola Soal: '
                        : 'Kelola Soal: '
                    ) . $record->judul_ujian)
                    ->modalWidth('5xl')
                    ->modalSubmitAction(fn(Action $action): Action => $action
                        ->label('Simpan Susunan Soal')
                        ->extraAttributes([
                            'wire:confirm' => 'Yakin susunan soal, isi pertanyaan, dan kunci jawabannya sudah benar semua?',
                        ]))

                    ->modalCancelAction(fn(Action $action): Action => $action->label('Batal'))
                    ->fillForm(fn($record): array => [
                        'soal_pg_ids' => Soal::where('used_in_jadwal_id', $record->id)
                            ->pluck('id')
                            ->map(fn($id): string => (string) $id)
                            ->all(),
                        'soal_essay_ids' => SoalEssay::whereNull('peserta_id')
                            ->where('used_in_jadwal_id', $record->id)
                            ->pluck('id')
                            ->map(fn($id): string => (string) $id)
                            ->all(),
                    ])
                    ->schema(fn($record): array => [
                        // ringkasan kuota soal dan juga bar proses
                        Placeholder::make('ringkasan_kuota')
                            ->hiddenLabel()
                            ->content(function (Get $get) use ($record): HtmlString {
                                $pgIds = self::parseIds($get('soal_pg_ids') ?? []);
                                $essayIds = self::parseIds($get('soal_essay_ids') ?? []);

                                return self::renderRingkasanKuota($record, $pgIds, $essayIds, false);
                            }),

                        // dua tab: review soal terpasang & pilih dari Bank Soal
                        Tabs::make('kelola_soal_tabs')
                            ->activeTab(fn(): int => self::isSoalLengkap($record) ? 1 : 2)
                            ->tabs([
                                Tab::make('Soal Terpasang')
                                    ->icon('heroicon-o-check-badge')
                                    ->schema([
                                        Placeholder::make('daftar_terpasang')
                                            ->hiddenLabel()
                                            ->content(function (Get $get) use ($record): HtmlString {
                                                $pgIds = self::parseIds($get('soal_pg_ids') ?? []);
                                                $essayIds = self::parseIds($get('soal_essay_ids') ?? []);

                                                return self::renderDaftarTerpasang($record, $pgIds, $essayIds, false);
                                            }),
                                    ]),

                                Tab::make('Pilih / Ubah Soal')
                                    ->icon('heroicon-o-plus-circle')
                                    ->hidden(fn(): bool => self::isUjianDimulai($record))
                                    ->schema([
                                        Grid::make(2)->schema([
                                            Select::make('filter_batch')
                                                ->label('Filter Batch Import')
                                                ->placeholder('Semua Batch')
                                                ->options(fn(): array => Soal::whereNotNull('batch_import')
                                                    ->pluck('batch_import', 'batch_import')
                                                    ->union(
                                                        SoalEssay::whereNull('peserta_id')
                                                            ->whereNotNull('batch_import')
                                                            ->pluck('batch_import', 'batch_import')
                                                    )
                                                    ->filter(fn($v) => filled($v))
                                                    ->unique()
                                                    ->sortDesc()
                                                    ->all())
                                                ->live(),

                                            Select::make('filter_kesulitan')
                                                ->label('Filter Tingkat Kesulitan')
                                                ->placeholder('Semua Level')
                                                ->options([
                                                    'mudah' => 'Mudah',
                                                    'sedang' => 'Sedang',
                                                    'susah' => 'Susah',
                                                ])
                                                ->live(),
                                            Select::make('filter_kategori')
                                                ->label('Filter Kategori')
                                                ->placeholder('Semua Kategori')
                                                ->searchable()
                                                ->options(fn(): array => Kategori::query()
                                                    ->orderBy('nama')
                                                    ->pluck('nama', 'nama')
                                                    ->all())
                                                ->live(),

                                        ]),

                                        CheckboxList::make('soal_pg_ids')
                                            ->label('Soal Pilihan Ganda (PG) Tersedia')
                                            ->helperText('Centang untuk menambahkan, hapus centang untuk melepas kembali ke Bank Soal.')
                                            ->searchable()
                                            ->columns(1)
                                            ->live()
                                            ->options(function (Get $get) use ($record): array {
                                                $terpilihIds = self::parseIds($get('soal_pg_ids') ?? []);
                                                $batch = $get('filter_batch');
                                                $level = $get('filter_kesulitan');
                                                $kategori = $get('filter_kategori');

                                                $tersedia = Soal::query()
                                                    ->where(fn(Builder $q) => $q
                                                        ->whereNull('used_in_jadwal_id')
                                                        ->orWhere('used_in_jadwal_id', $record->id))
                                                    ->when($batch, fn(Builder $q) => $q->where('batch_import', $batch))
                                                    ->when($level, fn(Builder $q) => $q->where('tingkat_kesulitan', $level))
                                                    ->when($kategori, fn(Builder $q) => $q->where('kategori', $kategori))

                                                    ->orderByDesc('id')
                                                    ->limit(200)
                                                    ->get();

                                                $semua = ! empty($terpilihIds)
                                                    ? Soal::query()
                                                    ->whereIn('id', $terpilihIds)
                                                    ->where(fn(Builder $q) => $q
                                                        ->whereNull('used_in_jadwal_id')
                                                        ->orWhere('used_in_jadwal_id', $record->id))
                                                    ->get()
                                                    ->concat($tersedia)
                                                    ->unique('id')
                                                    : $tersedia;

                                                return $semua->mapWithKeys(fn(Soal $soal): array => [
                                                    (string) $soal->id => sprintf(
                                                        '[%s | %s] %s',
                                                        strtoupper($soal->tingkat_kesulitan ?? 'sedang'),
                                                        self::getKategoriLabel($soal),
                                                        Str::limit(strip_tags((string) $soal->pertanyaan), 95)
                                                    ),
                                                ])->all();
                                            })
                                            ->disableOptionWhen(function (string|int $value, Get $get) use ($record): bool {
                                                $pg = array_map('strval', $get('soal_pg_ids') ?? []);
                                                $essay = array_map('strval', $get('soal_essay_ids') ?? []);

                                                if (in_array((string) $value, $pg, true)) {
                                                    return false;
                                                }

                                                [$kuotaPg] = self::getEffectiveKuota($record);
                                                $maxTotal = (int) ($record->jumlah_soal ?? 0);
                                                $penuhTotal = $maxTotal > 0 && (count($pg) + count($essay)) >= $maxTotal;
                                                $penuhPg = $kuotaPg !== null && count($pg) >= $kuotaPg;

                                                return $penuhTotal || $penuhPg;
                                            }),

                                        CheckboxList::make('soal_essay_ids')
                                            ->label('Soal Essay (Master) Tersedia')
                                            ->searchable()
                                            ->columns(1)
                                            ->live()
                                            ->options(function (Get $get) use ($record): array {
                                                $terpilihIds = self::parseIds($get('soal_essay_ids') ?? []);
                                                $batch = $get('filter_batch');
                                                $level = $get('filter_kesulitan');
                                                $kategori = $get('filter_kategori');

                                                $tersedia = SoalEssay::query()
                                                    ->whereNull('peserta_id')
                                                    ->where(fn(Builder $q) => $q
                                                        ->whereNull('used_in_jadwal_id')
                                                        ->orWhere('used_in_jadwal_id', $record->id))
                                                    ->when($batch, fn(Builder $q) => $q->where('batch_import', $batch))
                                                    ->when($level, fn(Builder $q) => $q->where('tingkat_kesulitan', $level))
                                                    ->when($kategori, fn(Builder $q) => $q->where('kategori', $kategori))

                                                    ->orderByDesc('id')
                                                    ->limit(200)
                                                    ->get();

                                                $semua = ! empty($terpilihIds)
                                                    ? SoalEssay::query()
                                                    ->whereNull('peserta_id')
                                                    ->whereIn('id', $terpilihIds)
                                                    ->where(fn(Builder $q) => $q
                                                        ->whereNull('used_in_jadwal_id')
                                                        ->orWhere('used_in_jadwal_id', $record->id))
                                                    ->get()
                                                    ->concat($tersedia)
                                                    ->unique('id')
                                                    : $tersedia;

                                                return $semua->mapWithKeys(fn(SoalEssay $soal): array => [
                                                    (string) $soal->id => sprintf(
                                                        '[%s | %s | %s poin] %s',
                                                        strtoupper($soal->tingkat_kesulitan ?? 'sedang'),
                                                        self::getKategoriLabel($soal),
                                                        $soal->bobot_poin ?? 10,
                                                        Str::limit(strip_tags((string) $soal->pertanyaan), 85)
                                                    ),
                                                ])->all();
                                            })
                                            ->disableOptionWhen(function (string|int $value, Get $get) use ($record): bool {
                                                $pg = array_map('strval', $get('soal_pg_ids') ?? []);
                                                $essay = array_map('strval', $get('soal_essay_ids') ?? []);

                                                if (in_array((string) $value, $essay, true)) {
                                                    return false;
                                                }

                                                [, $kuotaEssay] = self::getEffectiveKuota($record);
                                                $maxTotal = (int) ($record->jumlah_soal ?? 0);
                                                $penuhTotal = $maxTotal > 0 && (count($pg) + count($essay)) >= $maxTotal;
                                                $penuhEssay = $kuotaEssay !== null && count($essay) >= $kuotaEssay;

                                                return $penuhTotal || $penuhEssay;
                                            }),
                                    ]),

                            ]),
                        \Filament\Forms\Components\Checkbox::make('konfirmasi_simpan')
                            ->label('Saya yakin susunan soal, pertanyaan, dan kunci jawaban yang dipilih sudah benar.')
                            ->accepted()
                            ->dehydrated(false)
                            ->validationMessages([
                                'accepted' => 'Silakan centang konfirmasi terlebih dahulu sebelum menyimpan.',
                            ]),
                    ])
                    ->action(function ($record, array $data, Action $action): void {
                        if ($record->hasilUjians()->exists()) {
                            Notification::make()
                                ->title('Jadwal terkunci')
                                ->body('Ujian sudah memiliki peserta/hasil sehingga susunan soal tidak bisa diubah.')
                                ->danger()
                                ->send();
                            $action->halt();
                        }
                        $pgIds = self::parseIds($data['soal_pg_ids'] ?? []);
                        $essayIds = self::parseIds($data['soal_essay_ids'] ?? []);
                        [$kuotaPg, $kuotaEssay] = self::getEffectiveKuota($record);
                        $totalTerpilih = count($pgIds) + count($essayIds);

                        $maxTotal = (int) ($record->jumlah_soal ?? 0);
                        if ($maxTotal > 0 && $totalTerpilih < $maxTotal) {
                            $kurang = $maxTotal - $totalTerpilih;

                            Notification::make()
                                ->title('Soal belum terpenuhi')
                                ->body("Jumlah soal yang dipilih baru {$totalTerpilih}/{$maxTotal}. Tambahkan {$kurang} soal lagi sebelum menyimpan.")
                                ->danger()
                                ->send();

                            $action->halt();
                        }

                        if ($maxTotal > 0 && $totalTerpilih > $maxTotal) {
                            Notification::make()
                                ->title('Melebihi batas jumlah soal')
                                ->body("Maksimal total soal untuk jadwal ini adalah {$maxTotal} soal.")
                                ->danger()
                                ->send();

                            $action->halt();
                        }


                        if ($kuotaPg !== null && count($pgIds) < $kuotaPg) {
                            $kurangPg = $kuotaPg - count($pgIds);

                            Notification::make()
                                ->title('Soal PG belum terpenuhi')
                                ->body("Soal PG yang dipilih baru " . count($pgIds) . "/{$kuotaPg}. Tambahkan {$kurangPg} soal PG lagi.")
                                ->danger()
                                ->send();

                            $action->halt();
                        }

                        if ($kuotaEssay !== null && count($essayIds) < $kuotaEssay) {
                            $kurangEssay = $kuotaEssay - count($essayIds);

                            Notification::make()
                                ->title('Soal Essay belum terpenuhi')
                                ->body("Soal Essay yang dipilih baru " . count($essayIds) . "/{$kuotaEssay}. Tambahkan {$kurangEssay} soal Essay lagi.")
                                ->danger()
                                ->send();

                            $action->halt();
                        }

                        if ($kuotaPg !== null && count($pgIds) > $kuotaPg) {
                            Notification::make()
                                ->title('Melebihi kuota PG')
                                ->body("Maksimal soal PG adalah {$kuotaPg} soal.")
                                ->danger()
                                ->send();
                            $action->halt();
                        }

                        if ($kuotaEssay !== null && count($essayIds) > $kuotaEssay) {
                            Notification::make()
                                ->title('Melebihi kuota Essay')
                                ->body("Maksimal soal Essay adalah {$kuotaEssay} soal.")
                                ->danger()
                                ->send();
                            $action->halt();
                        }

                        $dilewati = 0;

                        DB::transaction(function () use ($record, $pgIds, $essayIds, &$dilewati): void {
                            // Soal PG: lepas yang di-uncheck, kunci yang baru dipilih
                            $lamaPg = Soal::where('used_in_jadwal_id', $record->id)->pluck('id')->all();
                            $lepasPg = array_diff($lamaPg, $pgIds);
                            $baruPg = array_diff($pgIds, $lamaPg);

                            if (! empty($lepasPg)) {
                                Soal::whereIn('id', $lepasPg)
                                    ->where('used_in_jadwal_id', $record->id)
                                    ->update(['used_in_jadwal_id' => null]);
                            }
                            if (! empty($baruPg)) {
                                $terkunciPg = Soal::whereIn('id', $baruPg)
                                    ->whereNull('used_in_jadwal_id')
                                    ->update(['used_in_jadwal_id' => $record->id]);
                                $dilewati += count($baruPg) - $terkunciPg;
                            }

                            // Soal Essay (master saja): lepas yang di-uncheck, kunci yang baru dipilih
                            $lamaEssay = SoalEssay::whereNull('peserta_id')
                                ->where('used_in_jadwal_id', $record->id)
                                ->pluck('id')->all();
                            $lepasEssay = array_diff($lamaEssay, $essayIds);
                            $baruEssay = array_diff($essayIds, $lamaEssay);

                            if (! empty($lepasEssay)) {
                                SoalEssay::whereNull('peserta_id')
                                    ->whereIn('id', $lepasEssay)
                                    ->where('used_in_jadwal_id', $record->id)
                                    ->update(['used_in_jadwal_id' => null]);
                            }
                            if (! empty($baruEssay)) {
                                $terkunciEssay = SoalEssay::whereNull('peserta_id')
                                    ->whereIn('id', $baruEssay)
                                    ->whereNull('used_in_jadwal_id')
                                    ->update(['used_in_jadwal_id' => $record->id]);
                                $dilewati += count($baruEssay) - $terkunciEssay;
                            }
                        });

                        $akhirPg = Soal::where('used_in_jadwal_id', $record->id)->count();
                        $akhirEssay = SoalEssay::whereNull('peserta_id')->where('used_in_jadwal_id', $record->id)->count();
                        $totalAkhir = $akhirPg + $akhirEssay;

                        $notif = Notification::make()
                            ->title($dilewati > 0 ? 'Tersimpan sebagian' : 'Susunan Soal Disimpan')
                            ->body($dilewati > 0
                                ? "Tersimpan {$totalAkhir} soal ({$akhirPg} PG + {$akhirEssay} Essay). {$dilewati} soal dilewati karena keburu dipakai jadwal lain."
                                : "Tersimpan {$totalAkhir} soal ({$akhirPg} PG + {$akhirEssay} Essay) untuk {$record->judul_ujian}.");

                        $dilewati > 0 ? $notif->warning()->send() : $notif->success()->send();
                    }),

                DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading(fn(Model $record): string => "Hapus Jadwal Ujian: {$record->judul_ujian}")
                    ->modalDescription('Apakah kamu yakin ingin menghapus jadwal ujian ini?')
                    ->modalSubmitActionLabel('Ya, Hapus')
                    ->modalCancelActionLabel('Batal'),
                Action::make('resetKodeAkses')
                    ->label('Reset Token')
                    ->icon('heroicon-o-key')
                    ->color('warning')
                    ->visible(fn(Model $record): string => "Reset Token: {$record->judul_ujian}")
                    ->requiresConfirmation()
                    ->modalHeading(fn(Model $record): string => "reset status login: {$record->name}")
                    ->modalDescription('kode akses baru akan dibuat')
                    ->action(function (Model $record): void {
                        do {
                            $kodeBaru = strtoupper(Str::random(6));
                        } while (JadwalUjian::where('kode_akses', $kodeBaru)->exists());

                        $expiredAt = now()->addMinutes(10);
                        $record->update([
                            'kode_akses' => $kodeBaru,
                            'kode_akses_expired_at' => $expiredAt,
                        ]);

                        Notification::make()
                            ->title('Token Baru berhasil dibuat')
                            ->body("kode: {$kodeBaru} (berlaku s.d. " . $expiredAt->format('H:i:s') . ')')
                            ->success()
                            ->send();
                    })
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function isUjianDimulai($record): bool
    {
        return array_key_exists('hasil_ujians_exists', $record->getAttributes())
            ? (bool) $record->hasil_ujians_exists
            : $record->hasilUjians()->exists();
    }

    private static function getEffectiveKuota($record): array
    {
        $kuotaPg = $record->kuota_pg;
        $kuotaEssay = $record->kuota_essay;

        if ($kuotaPg !== null && $kuotaEssay !== null && ((int) $kuotaPg + (int) $kuotaEssay) === 0) {
            return [null, null];
        }

        return [
            $kuotaPg !== null ? (int) $kuotaPg : null,
            $kuotaEssay !== null ? (int) $kuotaEssay : null,
        ];
    }

    private static function isSoalLengkap($record): bool
    {
        $pg = (int) ($record->soals_terpilih_count ?? $record->soalsTerpilih()->count());
        $essay = (int) ($record->soal_essay_terpilih_count ?? $record->soalEssayTerpilih()->count());
        $total = $pg + $essay;

        $maxTotal = (int) ($record->jumlah_soal ?? 0);
        [$kuotaPg, $kuotaEssay] = self::getEffectiveKuota($record);

        if ($maxTotal > 0 && $total >= $maxTotal) {
            return true;
        }

        if ($kuotaPg !== null && $kuotaEssay !== null && $pg >= $kuotaPg && $essay >= $kuotaEssay) {
            return true;
        }

        if ($maxTotal === 0 && ($kuotaPg !== null || $kuotaEssay !== null) && $total > 0) {
            $pgPenuh = $kuotaPg === null || $pg >= $kuotaPg;
            $essayPenuh = $kuotaEssay === null || $essay >= $kuotaEssay;

            return $pgPenuh && $essayPenuh;
        }

        return false;
    }

    private static function getKategoriLabel($soal): string
    {
        $kat = $soal->kategori;

        if (is_string($kat) && $kat !== '') {
            return $kat;
        }

        if (is_object($kat)) {
            return (string) ($kat->nama_kategori ?? $kat->nama ?? $kat->name ?? 'Umum');
        }

        return 'Umum';
    }

    private static function parseIds(array $values): array
    {
        return array_values(array_unique(array_filter(array_map('intval', $values))));
    }

    private static function renderRingkasanKuota($record, array $pgIds, array $essayIds, bool $isTerkunci): HtmlString
    {
        $jmlPg = count($pgIds);
        $jmlEssay = count($essayIds);
        $total = $jmlPg + $jmlEssay;
        $maxTotal = (int) ($record->jumlah_soal ?? 0);
        [$kuotaPg, $kuotaEssay] = self::getEffectiveKuota($record);

        $teksPg = $kuotaPg !== null ? "{$jmlPg}/{$kuotaPg} PG" : "{$jmlPg} PG";
        $teksEssay = $kuotaEssay !== null ? "{$jmlEssay}/{$kuotaEssay} Essay" : "{$jmlEssay} Essay";
        $teksTotal = $maxTotal > 0 ? "{$total}/{$maxTotal} Soal" : "{$total} Soal";

        $penuhSemuaKuota = $kuotaPg !== null
            && $kuotaEssay !== null
            && $jmlPg >= $kuotaPg
            && $jmlEssay >= $kuotaEssay;

        $warna = match (true) {
            $isTerkunci => '#64748b',
            $maxTotal > 0 && $total > $maxTotal => '#dc2626',
            ($maxTotal > 0 && $total === $maxTotal) || $penuhSemuaKuota => '#16a34a',
            default => '#2563eb',
        };

        $status = match (true) {
            $isTerkunci => 'Terkunci (Ujian Sudah Dimulai — Mode Lihat)',
            $maxTotal > 0 && $total > $maxTotal => 'Melebihi Batas!',
            ($maxTotal > 0 && $total === $maxTotal) || $penuhSemuaKuota => 'Kuota Penuh (Siap Simpan)',
            default => 'Masih Bisa Menambah',
        };

        $persen = $maxTotal > 0 ? min(100, (int) round(($total / $maxTotal) * 100)) : 0;
        $barHtml = $maxTotal > 0
            ? "<div style='margin-top:8px; height:6px; border-radius:999px; background:rgba(148,163,184,0.25); overflow:hidden;'>
                   <div style='height:100%; width:{$persen}%; background:{$warna}; transition:width .2s ease;'></div>
               </div>"
            : '';

        return new HtmlString("
            <div style='padding:12px 16px; border-radius:10px; border:1px solid {$warna}; background:rgba(148,163,184,0.08); font-size:13.5px; color:inherit;'>
                <div style='display:flex; flex-wrap:wrap; justify-content:space-between; gap:8px; align-items:center;'>
                    <div>
                        <strong>{$teksPg}</strong> &nbsp;|&nbsp;
                        <strong>{$teksEssay}</strong> &nbsp;|&nbsp;
                        <strong>Total: {$teksTotal}</strong>
                    </div>
                    <span style='color:{$warna}; font-weight:600;'>{$status}</span>
                </div>
                {$barHtml}
            </div>
        ");
    }

    private static function renderDaftarTerpasang($record, array $pgIds, array $essayIds, bool $isTerkunci): HtmlString
    {
        if (empty($pgIds) && empty($essayIds)) {
            $pesan = $isTerkunci
                ? 'Belum ada soal yang terpasang pada jadwal ini.'
                : 'Belum ada soal yang dipilih. Pindah ke tab <strong>Pilih / Ubah Soal</strong> untuk menambahkan soal dari Bank Soal.';

            return new HtmlString("
                <div style='padding:24px; text-align:center; border-radius:10px; border:1px dashed rgba(148,163,184,0.45); font-size:13.5px; opacity:0.85;'>
                    {$pesan}
                </div>
            ");
        }

        $soalPg = empty($pgIds)
            ? collect()
            : Soal::query()
            ->whereIn('id', $pgIds)
            ->where(fn(Builder $q) => $q->whereNull('used_in_jadwal_id')->orWhere('used_in_jadwal_id', $record->id))
            ->orderBy('id')
            ->get();

        $soalEssay = empty($essayIds)
            ? collect()
            : SoalEssay::query()
            ->whereNull('peserta_id')
            ->whereIn('id', $essayIds)
            ->where(fn(Builder $q) => $q->whereNull('used_in_jadwal_id')->orWhere('used_in_jadwal_id', $record->id))
            ->orderBy('id')
            ->get();

        $badgeLevel = function (?string $level): string {
            $lv = strtolower((string) ($level ?? 'sedang'));
            $bg = match ($lv) {
                'mudah' => 'rgba(22,163,74,0.16)',
                'susah' => 'rgba(220,38,38,0.16)',
                default => 'rgba(217,119,6,0.16)',
            };
            $fg = match ($lv) {
                'mudah' => '#16a34a',
                'susah' => '#dc2626',
                default => '#d97706',
            };
            $teks = e(strtoupper($lv));

            return "<span style='font-size:11px; font-weight:600; padding:2px 7px; border-radius:999px; background:{$bg}; color:{$fg};'>{$teks}</span>";
        };

        $renderItem = function (int $no, string $pertanyaan, string $kategori, ?string $level, ?string $batch, string $extraBadge) use ($badgeLevel): string {
            $teks = e(Str::limit(strip_tags($pertanyaan), 140));
            $kat = e($kategori ?: 'Umum');
            $batchBadge = $batch
                ? "<span style='font-size:11px; padding:2px 7px; border-radius:999px; background:rgba(148,163,184,0.18);'>Batch: " . e($batch) . '</span>'
                : '';

            return "
                <div style='display:flex; gap:10px; align-items:flex-start; padding:9px 12px; border-bottom:1px solid rgba(148,163,184,0.18); font-size:13px;'>
                    <span style='min-width:24px; font-weight:600; opacity:0.75;'>{$no}.</span>
                    <div style='flex:1; min-width:0;'>
                        <div style='display:flex; flex-wrap:wrap; gap:6px; align-items:center; margin-bottom:4px;'>
                            {$badgeLevel($level)}
                            <span style='font-size:11px; font-weight:600; padding:2px 7px; border-radius:999px; background:rgba(37,99,235,0.14); color:#2563eb;'>{$kat}</span>
                            {$extraBadge}
                            {$batchBadge}
                        </div>
                        <div style='line-height:1.45;'>{$teks}</div>
                    </div>
                </div>
            ";
        };

        $html = "<div style='max-height:420px; overflow-y:auto; display:flex; flex-direction:column; gap:14px; padding-right:4px;'>";

        if ($soalPg->isNotEmpty()) {
            $html .= "<div style='border:1px solid rgba(148,163,184,0.28); border-radius:10px; overflow:hidden;'>
                <div style='padding:8px 12px; background:rgba(148,163,184,0.12); font-weight:600; font-size:13px;'>
                    Pilihan Ganda (PG) — {$soalPg->count()} soal
                </div>";
            foreach ($soalPg->values() as $i => $s) {
                $kunci = "<span style='font-size:11px; font-weight:600; padding:2px 7px; border-radius:999px; background:rgba(148,163,184,0.18);'>Kunci: " . e((string) $s->kunci_jawaban) . '</span>';
                $html .= $renderItem($i + 1, (string) $s->pertanyaan, self::getKategoriLabel($s), $s->tingkat_kesulitan, $s->batch_import, $kunci);
            }
            $html .= '</div>';
        }

        if ($soalEssay->isNotEmpty()) {
            $html .= "<div style='border:1px solid rgba(148,163,184,0.28); border-radius:10px; overflow:hidden;'>
                <div style='padding:8px 12px; background:rgba(148,163,184,0.12); font-weight:600; font-size:13px;'>
                    Essay — {$soalEssay->count()} soal
                </div>";
            foreach ($soalEssay->values() as $i => $s) {
                $poin = "<span style='font-size:11px; font-weight:600; padding:2px 7px; border-radius:999px; background:rgba(148,163,184,0.18);'>" . (int) ($s->bobot_poin ?? 10) . ' poin</span>';
                $html .= $renderItem($i + 1, (string) $s->pertanyaan, self::getKategoriLabel($s), $s->tingkat_kesulitan, $s->batch_import, $poin);
            }
            $html .= '</div>';
        }

        if (! $isTerkunci) {
            $html .= "<div style='font-size:12px; opacity:0.75;'>Mau melepas atau menukar soal? Pindah ke tab <strong>Pilih / Ubah Soal</strong> lalu ubah centangnya, kemudian klik <strong>Simpan Susunan Soal</strong>.</div>";
        }

        $html .= '</div>';

        return new HtmlString($html);
    }
}
