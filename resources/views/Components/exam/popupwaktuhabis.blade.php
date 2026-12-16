<div  id="PopUpWaktuHabis" style="font-family: 'Poppins',sans-serif;" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 backdrop-blur-[2px] p-4 transition-opacity">\
    <div style="box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.25);" class="w-full max-w-[490px] bg-[#EBEBEB] rounded-[24px] px-7 py-9 md:px10 md:py-10 flex flex-col items-center text-center ">
        <div class="w-16 h-16 md:w-[70px] md:h-[70px] rounded-full bg-[#DCFCE7] border-2 border-[#0A7A16]/20 flex items-center justify-center mb-5 shadow-sm">
            {{-- icon timer --}}
            <svg class="w-8 h-8 md:w-9 md:-9 text-[#0A7A16]" fill="none" stroke="currentcollor" stroke-width="2.2" viewbox="0 0 24 24">
                <path stroke-linecap = "round" stroke-line-join ="round" d="M12 8v4l2.5 2.5"></path>
                <path stroke-linecap = "round" stroke-line-join ="round" d="M12 21a8 8 0 100-16 8 8  0 000 16z"></path>
                <path stroke-linecap = "round" stroke-line-join ="round" d="M9 2h6M12 2V3"></path>
            </svg>
        </div>

        <h3 class="font-bold text-xl md:text-[23px] text-[#0A7A16] leading-snug mb-3">
            Mohon Maaf waktu pengerjaan <br class="hidden sm:block"> Ujian telah habis
        </h3>

        <p class="font-medium text-xs md:text[13px] text-[#15803D] leading-relaxed  max-w-[390px] mb-7">
            Seluruh jawaban yang telah anda jawab telah  terkirim dan telah di akumulasikan  secara otomatis menjadi nilai  melalui sistem ujian ini
        </p>

        <button type="button" id="btnSelanjutnyaWaktuHabis" class="w-full max-w-[350px] mx-auto py-3 px-6 bg-[#058C14] hover:bg-[#047310] active:scale-[0.98] text-white font-bold text-base md:text-[17px] rounded-[13px] shadow-md transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
            <span>Selanjutnya</span>
            <span id="countdownwaktu" class="text-white/75 font-semibold text-sm md:text-[15px]">(5s)</span>
        </button>   
    </div>
</div> 