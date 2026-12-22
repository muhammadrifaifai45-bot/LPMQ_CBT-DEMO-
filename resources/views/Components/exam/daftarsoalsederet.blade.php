{{-- aside agar tampil di samping soal dan responsive --}}
<aside class="w-full lg:w-[320px] xl:w-[350px] shrink-0 bg-[#FAFAFA] border-t lg:border-t-0 lg:border-1 border-gray-30 shadow[0_-4px_12px_rgba(0,0,0,0,0,0.03)] lg:shadow-[-6px_0_15px_rba(0,0,0,0,0.04)] px-5 py-6 flex flex-col justify-between">
    <div>
        <div class="text-center pb-4 border-b border-gray-200">
            <h2 class="text-base md:etxt-lg font-bold text-gray-800">Daftar Soal</h2>
            <p class="text-xs text-gray-600 mt-1.5">
                Terjawab 
                <span id="countTerjawab" class="font-bold text-blue-600">0</span>
                <span  id="countTotal"  class="font-bold">0</span>
                <span class="mx-1.5 text-gray-300">|</span>
                <span id="countTidakYakin"  class="font-bold text-amber-600">0</span>
            </p>
        </div>
        <div id="gridDaftarSoal" class="grid grid-cols-5 sm:grid-cols-8 lg:grid-cols-5 gap-2 my-5 max-h-[340px] overflow-y-auto pr-1">
        </div>
    </div>

    <div class="pt-4 border-t border-gray-200 flex flex-wrap items-center justify-center gap-x-4 gap-y-2 text-[11px] font-medium text-gray-600">
        <div class="flex items-center gap-1.5">
            <span class="w-3 h-3 rounded bg-[#2563EB] inline-block shadow-xs"></span>
            <span>Terjawab</span>
        </div>
        <div class="flex items-center gap-1.5">
            <span class="w-3 h3 rounded bg-[#FACC15] inline-block shadow-xs"></span>
            <span>Ragu Ragu</span>
        </div>
    </div>
</aside>