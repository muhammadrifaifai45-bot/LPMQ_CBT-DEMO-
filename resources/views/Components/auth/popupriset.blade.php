<div id="Popupriset" style="font-family: 'Poppins', sans-serif;" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 backdrop-blur-[2px] p-4 transition-opacity">
    <div style="box-shadow: 0px 8px 30px rgba(0, 0, 0, 0.25)" class="w-full max-w-[480px] bg-[#ffffff] rounded-[22px] px-7 py-8 md:px-9 md:py-9 flex flex-col items-center text-center">
        <img src="{{ asset('asset/images/alert.png') }}" alt="peringatan riset" class="w-16 h-16 md:w-[72px] md:h-[72px] object-contain mb-5">

        <h3 class="font-bold text-xl md:text-[23px] text-[#127218] leading-snug mb-7">
            Akun sedang aktif, harap lapor <br class="hidden sm:block"> proktor untuk melakukan <br class="hidden sm:block"> Request Reset token
        </h3>

        <button type="button" id="btnReqlog" class="w-full max-w-[350px] py-3 px-6 bg-[#FF0000] hover:bg-[#D90000] active:scale-[0.98] text-[#FFFFFF] font-bold text-base md:text-[18px] rounded-[13px] shadow-md transition-all cursor-pointer mb-3.5">
            Request Reset Token
        </button>

        <button type="button" id="btnReqbatal" class="w-full max-w-[215px] py-3 px-5 bg-[#E9E9E9] hover:bg-[#DCDCDC] active:scale-[0.98] border-2 border-[#000000]/20 text-[#8E8E93] font-bold text-base md:text-[18px] rounded-[13px] transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
            <svg class="w-5 h-5 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6L18 18"></path>
            </svg>
            <span>Batal/kembali</span>
        </button>
    </div>
</div>