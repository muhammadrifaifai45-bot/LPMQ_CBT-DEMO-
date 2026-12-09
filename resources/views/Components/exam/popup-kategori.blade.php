<div id="PopupNextSection"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/55 backdrop-blur-xs transition-opacity">
    <div style="box-shadow: 0px 12px 32px rgba(0, 0, 0, 0.22);"
        class="bg-[#FFFFFF] w-full max-w-[540px] rounded-[28px] p-7 md:p-10 flex flex-col items-center text-center relative border border-emerald-100">

        {{-- Badge & Ikon --}}

        <img src="{{ asset('asset/images/alert.png') }}" alt="konfirmasi pindah kategori"
            class="w-24 h-24 md:w-28 md:h-28 object-contain mb-5 drop-shadow-xs">

        {{-- Judul utama (diisi dinamis lewat JS) --}}
        <h2 id="teksPopupNextSection"
            class="font-bold text-xl md:text-[23px] text-gray-900 leading-snug mb-2.5">
            Yakin ingin melanjutkan ke soal kategori berikutnya?
        </h2>

        {{-- Catatan pendukung --}}
        <p class="text-xs md:text-sm text-gray-500 max-w-md leading-relaxed mb-8">
            Pastikan jawaban pada kategori saat ini sudah sesuai. Kamu tetap bisa memantau status jawaban pada panel daftar soal.
        </p>

        {{-- Tombol Aksi --}}
        <div class="flex flex-col-reverse sm:flex-row items-center justify-center gap-3.5 w-full">
            <button type="button" id="btnBatalNextSection"
                class="w-full sm:w-[165px] py-3 px-5 rounded-xl bg-[#FF0000] hover:bg-[#D90000] active:scale-[0.98] text-white font-semibold text-sm md:text-base transition-all cursor-pointer">
                Batal
            </button>

            <button type="button" id="btnYakinNextSection"
                class="w-full sm:w-[195px] py-3 px-5 rounded-xl bg-[#058C14] hover:bg-[#047310] active:scale-[0.98] text-white font-semibold text-sm md:text-base shadow-md shadow-emerald-600/20 flex items-center justify-center gap-2 transition-all cursor-pointer">
                <span>Ya, Lanjutkan</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>
    </div>
</div>