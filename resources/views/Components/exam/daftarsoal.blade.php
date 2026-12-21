{{-- aside agar tampil di samping soal dan responsive --}}
<aside class="w-full lg:w-[420px] xl:w-[460px] shrink-0 bg-[#F8FAFC] border-t-2 lg:border-t-0 lg:border-l-2 border-gray-200/90 shadow-[0_-8px_20px_rgba(0,0,0,0,0.05)] lg:shadow-[-12px_0_28px_-4px_rgba(0,0,0,0,0.08)] px-6 py-8 flex flex-col justify-between relative z-10">
    <div>
        <div class="text-center pb-4 border-b border-gray-200">
            <h2 class="text-base md:text-lg font-bold text-gray-800">Daftar Soal</h2>
            <p class="text-xs text-gray-600 mt-1.5">
                Terjawab:
                <span id="countTerjawab" class="font-bold text-blue-600">0</span>
                /
                <span id="countTotal" class="font-bold text-gray-900">0</span>
                <span class="mx-1.5 text-gray-300">|</span>
                Tidak Yakin:
                <span id="countTidakYakin" class="font-bold text-amber-600">0</span>
            </p>
        </div>

        <div id="gridDaftarSoal" class="grid grid-cols-5 sm:grid-cols-8 lg:grid-cols-5 gap-2 my-5 max-h-[340px] overflow-y-auto pr-1">
        </div>
    </div>

    <div class="pt-4 border-t border-gray-200 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-[11px] font-medium text-gray-600">
        <div class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded bg-[#EF4444] inline-block shadow-xs"></span>
            <span>Belum Dijawab</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded bg-[#2563EB] inline-block shadow-xs"></span>
            <span>Terjawab</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded bg-[#FACC15] inline-block shadow-xs"></span>
            <span>Ragu-ragu</span>
        </div>
    </div>
</aside>
