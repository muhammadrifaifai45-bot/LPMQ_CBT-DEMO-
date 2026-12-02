<div id ="modalDaftarSoal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40
backdrop-blur-[2px] p-4">
    <div class="relative w-full max-w-[460px] bg-white rounded-[24px] shadow-2xl px-6 py-5">
        <button type="button" id="btnCloseModal" aria-label="Tutup Daftar Soal"
            class="absolute top-5 right-5 text-gray-400 hover:text-gray-700
    transition-colors cursor-pointer">

            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <div class="text-center mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Daftar Soal</h2>
            <p class="text-xs text-gray-600 mt-1">
                Terjawab: <span id="countTerjawab" class="font-semibold text-gray-900">13</span> / <span
                    id="countTotal">50</span>
                <span class="mx-1 text-gray-400">|</span>
                Tidak Yakin: <span id="countTidakYakin" class="font-semibold text-gray-900">3</span>
            </p>
        </div>
        <div id="gridDaftarSoal" class="grid grid-cols-10 gap-1.5 my-4">
            @for ($i =1; $i <= 50; $i++)
            <button type="button" data-soal="{{ $i }}"
            class="soal-item h-8 rounded-[6px] text-xs font-medium flex items-center justify-center
            transition-all cursor-pointer bg-[#E5E5E5] text-gray800 hover:brightness-95">
        {{ $i }}
        </button>
        @endfor
        </div>

        <div class="flex items-center justify-center flex-wrap gap-x-2 gap-y-1 text-[11px] font-medium mt-3 mb-4">
            <span><span class="text-[#16A34A]">Hijau:</span> <span class="text-gray-700">Terjawab</span></span>
            <span class="text-gray-300">|</span>
            <span><span class="text-[#EAB308]">Kuning:</span> <span class="text-gray-700">Tidak Yakin</span></span>
            <span class="text-gray-300">|</span>
            <span><span class="text-[#9CA3AF]">Abu:</span> <span class="text-gray-700">Belum Dijawab</span></span>
        </div>

        <button
            type="button"
            id="btnKembaliKeSoal"
            class="w-full py-2.5 rounded-[10px] bg-[#15803D] hover:bg-[#166534] text-white text-sm font-semibold shadow-sm transition-colors cursor-pointer"
        >
            Kembali ke Soal
        </button>
        </div>
    </div>
