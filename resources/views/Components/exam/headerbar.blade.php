<header class="w-full max-w-[1140px] mx-auto flex flex-col md:flex-row items-center justify-between gap-4 mb-5 px-2">
    <div class="flex items-center gap-3 self-start md:self-auto">
        <img src="{{ asset('asset/images/kemenag_logo.png') }}" alt="Logo KementrianAgama" class="w-12 h-12 object-contain">
        <div class="text-white leading-tight">
            <div class="font-bold text-4xl tracking-wide leading-none">LPMQ</div>
            <div class="text-[30px] text-white/90 font-normal mt-1">Lajnah Pentashihan Mushaf <br> AL-Q'uran</div>

        </div>
    </div>

    <div class="flex flex-wrap items-center gap-6 md:gap-10">
        <div style="background: linear-gradient(32deg, #058C14, #A1F2A6)" class="flex items-center justify-between gap-4 pl-5 pr-1.5 py-1.5 rounded-full shadow-md">
            <div class="flex items-center gap-2 text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"></path>
                </svg>  
                <span class="text-sm font-medium tracking-wide">Sisa Waktu</span>
            </div>

            <div class="bg-white rounded-full px-5 py-1 flex items-center gap-4 text-gray-800 shadow-inner">
                <div class="text-center">
                    <div id="timerJam" class="text-sm font-bold leading-none">0</div>
                    <div class="text-[8px] font-semibold tracking-wider text-gray-500 uppercase mt-0.5">JAM</div>
                </div>
                <div class="text-center">
                    <div id="timerMenit" class="text-sm font-bold leading-none">05</div>
                    <div class="text-[8px] font-semibold tracking-wider text-gray-500 uppercase mt-0.5">MENIT</div>
                </div>
                <div class="text-center">
                    <div id="timerDetik" class="text-sm font-bold leading-none">00</div>
                    <div class="text-[8px] font-semibold tracking-wider text-gray-500 uppercase mt-0.5">DETIK</div>
                </div>

            </div>
        </div>
        {{-- <div class="text-white font-medium text-lg md:text-xl tracking-wide">
            Soal Nomor <span id="Soalnumber">1</span>
        </div> --}}
    </div>

</header>