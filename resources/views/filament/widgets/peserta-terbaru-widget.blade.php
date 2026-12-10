<x-filament-widgets::widget>
    @php
        $pesertaTerbaru = \App\Models\Peserta::latest()->take(5)->get();
    @endphp

    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-xs">
        <div class="mb-4 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <x-heroicon-s-user-group class="h-6 w-6 text-gray-900" />
                <h3 class="text-base font-bold text-[#1B7A24]">
                    Data Peserta Terbaru
                </h3>
            </div>

            <a
                href="{{ \App\Filament\Resources\Pesertas\PesertaResource::getUrl() }}"
                class="inline-flex items-center gap-1.5 rounded-full bg-[#95D097] px-4 py-1.5 text-xs font-semibold text-gray-900 transition hover:bg-[#7ec280]"
            >
                <span>Lihat Semua</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-sm">
                <thead>
                    <tr class="bg-[#DCDCDC] text-gray-900">
                        <th class="rounded-l-xl px-4 py-3 font-semibold">No.</th>
                        <th class="px-4 py-3 font-semibold">Nama Peserta</th>
                        <th class="px-4 py-3 font-semibold">NIK</th>
                        <th class="px-4 py-3 font-semibold">Tanggal Daftar</th>
                        <th class="rounded-r-xl px-4 py-3 font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-gray-700">
                    @forelse ($pesertaTerbaru as $index => $peserta)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $index + 1 }}</td>
                            <td class="px-4 py-3">{{ $peserta->nama ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $peserta->NIK ?? '-' }}</td>
                            <td class="px-4 py-3">
                                {{ optional($peserta->created_at)->format('d/m/Y') ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <a
                                    href="{{ \App\Filament\Resources\Pesertas\PesertaResource::getUrl('edit', ['record' => $peserta]) }}"
                                    class="text-xs font-semibold text-[#1B7A24] hover:underline"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-xs text-gray-400">
                                Belum ada data peserta terbaru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-filament-widgets::widget>