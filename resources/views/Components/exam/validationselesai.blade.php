<div id="validationselesai" style="font-family: 'Poppins', sans-serif;"
    class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 backdrop-blur-[2px] p-4 transition-opacity">
    <div style="box-shadow: 0px 10px 35px rgba(0, 0, 0, 0.22)"
        class="w-full max-w-[460px] max-h-[90vh] overflow-y-auto bg-[#FFFFFF] rounded-[28px] px-7 py-8 md:px-9 md:py-9 flex flex-col items-center text-center">

        <div class="w-16 h-16 rounded-2xl bg-[#FEF3C7] flex items-center justify-center mb-5 shrink-0">
            <svg class="w-8 h-8 text-[#D97706]" fill="currentColor" viewBox="0 0 24 24">
                <path fill-rule="evenodd"
                    d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z"
                    clip-rule="evenodd" />
            </svg>
        </div>

        <h3 class="font-bold text-xl md:text-[24px] text-[#062E1B] leading-snug mb-2">
            Konfirmasi Selesai Ujian
        </h3>

        <p class="font-normal text-xs md:text-[13px] text-gray-500 leading-relaxed mb-6">
            Apakah Anda Yakin ingin mengakhiri dan mengumpulkan <br class="hidden sm:block"> Seluruh jawaban ujian anda sekarang <span class="text-gray-500 font-medium">Sisa waktu ujian anda Tersisa : </span> <span id="TimerValidationSelesai" class="font-bold text-blue-500">00:00:00</span>
        </p>




        <div class="w-full bg-[#F8F6F1] rounded-2xl p-4 md:p-5 mb-4 space-y-3 text-xs md:text-[13px]">
            <div class="flex items-center justify-between">
                <span class="font-medium text-gray-600">Soal Sudah Di jawab:</span>
                <span id="statSudahDijawab" class="font-bold text-[#058C14]">0 soal</span>
            </div>

            <div class="flex items-center justify-between">
                <span class="font-medium text-gray-600">Di tandai Ragu Ragu</span>
                <span id="statRaguRagu" class="font-bold text-[#058C14]">0 soal</span>
            </div>

            <div class="flex items-center justify-between">
                <span class="font-medium text-gray-600">Belum Di jawab:</span>
                <span id="statBelumDijawab" class="font-bold text-[#058C14]">0 soal</span>
            </div>
        </div>

        <div id="boxPeringatanSelesai"
            class="w-full bg-[#FEE2E2]/80 rounded-xl p-3.5 mb-6 flex items-start gap-2.5 text-left">
            <svg class="w-4 h-4 text-[#DC2626] shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                    clip-rule="evenodd" />
            </svg>
            <p id="teksPeringatanSelesai" class="font-medium text-[11px] md:text-xs text-[#B91C1C] leading-relaxed">
                Peringatan: Anda masih memiliki soal belum di jawab atau berstatus Ragu ragu silahkan cek kembali
            </p>
        </div>

        <div class="w-full flex items-center gap-3">
            <button id="btnPeriksaLagi" type="button"
                class="w-full py-3.5 px-5 bg-[#F3F4F6] hover:bg-[#E5E7EB] active:scale-[0.98] text-[#1F2937] font-bold text-xs md:text-sm rounded-xl transition-all cursor-pointer">
                Periksa Lagi
            </button>
            <button id="btnYaKumpulkan" type="button" class="hidden w-full py-3.5 px-5  bg-[#058C14] hover:bg-[#047310] active:scale-[0.98] text-[#FFFFFF] font-bold text-xs md:text-sm rounded-xl transition-all cursor-pointer">
                Selesai
            </button>
        </div>

    </div>
</div>