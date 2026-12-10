<x-filament-widgets::widget>
    <x-filament::section>
        @php
            $menus = [
                [
                    'title' => 'Data Peserta',
                    'url' => \App\Filament\Resources\Pesertas\PesertaResource::getUrl(),
                ],
                [
                    'title' => 'Data Soal',
                    'url' => \App\Filament\Resources\Soals\SoalResource::getUrl(),
                ],
                [
                    'title' => 'Jadwal Ujian',
                    'url' => \App\Filament\Resources\JadwalUjians\JadwalUjianResource::getUrl(),
                ],
                [
                    'title' => 'Hasil Ujian',
                    'url' => \App\Filament\Resources\HasilUjians\HasilUjianResource::getUrl(),
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($menus as $menu)
                <a
                    href="{{ $menu['url'] }}"
                    class="group flex items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3 shadow-2xs transition hover:border-green-500 hover:bg-green-50/40"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-700">
                            <x-heroicon-o-squares-2x2 class="h-5 w-5" />
                        </span>
                        <span class="truncate text-sm font-semibold text-gray-800 group-hover:text-green-700">
                            {{ $menu['title'] }}
                        </span>
                    </div>

                    <x-heroicon-m-chevron-right class="h-4 w-4 shrink-0 text-gray-400 transition group-hover:translate-x-0.5 group-hover:text-green-700" />
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>