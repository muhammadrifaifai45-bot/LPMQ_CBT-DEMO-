<?php

namespace App\Filament\Resources\Soals\Pages;

use App\Exports\TemplateSoalExport;
use App\Filament\Resources\Soals\SoalResource;
use App\Imports\SoalImport;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ListSoals extends ListRecords
{
    protected static string $resource = SoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadTemplate')
                ->label('Download Template')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->action(fn () => Excel::download(
                    new TemplateSoalExport(),
                    'template-bank-soal.xlsx'
                )),

            Action::make('importExcel')
                ->label('Import Excel')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('success')
                ->modalHeading('Import Bank Soal (PG & Essay)')
                ->modalDescription('Upload file Excel sesuai template. Soal PG masuk ke Bank Soal PG dan Essay masuk ke Bank Soal Essay (master).')
                ->modalSubmitActionLabel('Import Sekarang')
                ->schema([
                    TextInput::make('batch_import')
                        ->label('Nama Batch Import')
                        ->required()
                        ->maxLength(100)
                        ->default(fn (): string => 'BATCH-' . now()->format('Ymd-His'))
                        ->helperText('Bisa diubah sesuai kebutuhan, contoh: TRYOUT-1-2026'),

                    FileUpload::make('file_excel')
                        ->label('File Excel (.xlsx / .xls)')
                        ->required()
                        ->disk('local')
                        ->directory('imports-temp')
                        ->visibility('private')
                        ->maxSize(5120)
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                        ])
                        ->helperText('Maksimal 5 MB. Gunakan header dari tombol Download Template.'),
                ])
                ->action(function (array $data): void {
                    $file = $data['file_excel'] ?? null;

                    if (! $file || ! Storage::disk('local')->exists($file)) {
                        Notification::make()
                            ->title('File tidak ditemukan')
                            ->body('Silakan upload ulang file Excel.')
                            ->danger()
                            ->send();

                        return;
                    }

                    $fullPath = Storage::disk('local')->path($file);
                    $import = new SoalImport(trim($data['batch_import']));

                    try {
                        Excel::import($import, $fullPath);
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Import gagal diproses')
                            ->body($e->getMessage())
                            ->danger()
                            ->persistent()
                            ->send();

                        return;
                    } finally {
                        if (Storage::disk('local')->exists($file)) {
                            Storage::disk('local')->delete($file);
                        }
                    }

                    $totalBerhasil = $import->berhasilPg + $import->berhasilEssay;
                    $ringkasan = "PG: {$import->berhasilPg} | Essay: {$import->berhasilEssay} | Batch: {$data['batch_import']}";

                    if (empty($import->gagal)) {
                        Notification::make()
                            ->title('Import berhasil')
                            ->body($ringkasan)
                            ->success()
                            ->send();

                        return;
                    }

                    $contohGagal = array_slice($import->gagal, 0, 5);
                    $sisa = count($import->gagal) - count($contohGagal);
                    $detailGagal = implode(' | ', $contohGagal);

                    if ($sisa > 0) {
                        $detailGagal .= " | (+{$sisa} baris lainnya)";
                    }

                    $notif = Notification::make()
                        ->title($totalBerhasil > 0 ? 'Import selesai dengan catatan' : 'Semua baris gagal diimport')
                        ->body("{$ringkasan} — Gagal (" . count($import->gagal) . "): {$detailGagal}")
                        ->persistent();

                    $totalBerhasil > 0 ? $notif->warning()->send() : $notif->danger()->send();
                }),

            Action::make('uploadZipGambar')
                ->label('Upload Gambar / ZIP')
                ->icon('heroicon-o-photo')
                ->color('info')
                ->modalHeading('Upload Gambar Soal (Satuan atau ZIP)')
                ->modalDescription('Bisa upload file gambar langsung (jpg, jpeg, png, webp, gif) atau file .zip berisi kumpulan gambar. Nama file harus sama persis dengan kolom nama_file_gambar di Excel.')
                ->modalSubmitActionLabel('Simpan Gambar')
                ->schema([
                    FileUpload::make('file_zip')
                        ->label('File Gambar atau ZIP')
                        ->required()
                        ->disk('local')
                        ->directory('imports-temp')
                        ->visibility('private')
                        ->maxSize(51200) // 50 MB
                        ->acceptedFileTypes([
                            'application/zip',
                            'application/x-zip-compressed',
                            'multipart/x-zip',
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                            'image/gif',
                        ])
                        ->preserveFilenames()
                        ->helperText('Format: jpg, jpeg, png, webp, gif, atau zip.'),
                ])
                ->action(function (array $data): void {
                    $file = $data['file_zip'] ?? null;

                    if (! $file || ! Storage::disk('local')->exists($file)) {
                        Notification::make()
                            ->title('File tidak ditemukan')
                            ->danger()
                            ->send();

                        return;
                    }

                    $fullPath = Storage::disk('local')->path($file);
                    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                    $extFile = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    $berhasil = 0;
                    $dilewati = 0;

                    try {
                        if (in_array($extFile, $allowedExt, true)) {
                            $fileName = basename($file);
                            $stream = Storage::disk('local')->readStream($file);

                            if ($stream) {
                                Storage::disk('public')->put('soal-images/' . $fileName, $stream);
                                if (is_resource($stream)) {
                                    fclose($stream);
                                }
                                $berhasil++;
                            } else {
                                $dilewati++;
                            }
                        } else {
                            $zip = new \ZipArchive();

                            if ($zip->open($fullPath) !== true) {
                                Notification::make()
                                    ->title('File ZIP gagal dibuka')
                                    ->body('Pastikan file benar-benar berformat .zip dan tidak rusak.')
                                    ->danger()
                                    ->send();

                                return;
                            }

                            try {
                                for ($i = 0; $i < $zip->numFiles; $i++) {
                                    $entryName = $zip->getNameIndex($i);

                                    if (! $entryName || str_ends_with($entryName, '/') || str_contains($entryName, '__MACOSX')) {
                                        continue;
                                    }

                                    $fileName = basename($entryName);
                                    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                                    if (! in_array($ext, $allowedExt, true)) {
                                        $dilewati++;
                                        continue;
                                    }

                                    $stream = $zip->getStream($entryName);
                                    if (! $stream) {
                                        $dilewati++;
                                        continue;
                                    }

                                    Storage::disk('public')->put('soal-images/' . $fileName, $stream);

                                    if (is_resource($stream)) {
                                        fclose($stream);
                                    }

                                    $berhasil++;
                                }
                            } finally {
                                $zip->close();
                            }
                        }
                    } finally {
                        if (Storage::disk('local')->exists($file)) {
                            Storage::disk('local')->delete($file);
                        }
                    }

                    Notification::make()
                        ->title('Upload selesai')
                        ->body("Berhasil disimpan: {$berhasil} gambar | Dilewati: {$dilewati} file")
                        ->success()
                        ->send();
                }),

            CreateAction::make(),
        ];
    }
}
