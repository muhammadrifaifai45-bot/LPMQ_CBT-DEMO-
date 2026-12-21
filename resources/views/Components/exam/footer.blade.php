<footer class="w-full max-w-[1140px] mx-auto mt-6 px-2 flex flex-col sm:flex-row items-center justify-between gap-4">
<button type="button" id="btnSebelum" class="w-full sm:w-[220px] py-2.5 px-5 bg-[#FF0000] hover:bg-[#D90000] active:scale-[0.98] text-white text-xs md:text-sm font-medium rounded-lg shadow-md inline-flex items-center justify-center gap-3 transition-all cursor-pointer">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
    </svg>  
    <span>Soal Sebelumnya</span>
</button>

{{-- <label
        id="labelTidakYakin"
        for="checkTidakYakin"
        class="w-full sm:w-[220px] py-2.5 px-5 bg-[#EBCB3E] hover:bg-[#DFBE2B] active:scale-[0.98] text-white text-xs md:text-sm font-medium rounded-lg shadow-md inline-flex items-center justify-center gap-2.5 transition-all cursor-pointer select-none"
    >
        <input 
            id="checkTidakYakin" 
            type="checkbox" 
            class="w-3.5 h-3.5 rounded bg-white/80 border-transparent text-yellow-600 focus:ring-0 cursor-pointer"
        >
        <span>Tidak Yakin</span>
    </label> --}}

    <button type="button" id="btnSelanjutnya" class="w-full sm:w-[220px] py-2.5 px-5 bg-[#2196F3] hover:bg-[#1976D2] active:scale-[0.98] text-white text-xs md:text-sm font-medium rounded-lg shadow-md inline-flex items-center justify-center gap-3 transition-all cursor-pointer">
        <span>Soal Berikutnya</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
        </svg>
    </button>
</footer>