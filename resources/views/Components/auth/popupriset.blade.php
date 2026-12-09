<div id="Popupriset" style="font-family: 'Poppins', sans-serif,;"class="hidden fixed inset-0 z-50 items-center justify-center bg-black/50 backdrop-blur-[2px] p-4 transition-opacity">
    <div style="box-shadow: 0px 8px 30px rgba(0, 0, 0, 0.25)" class="w-full max-w-[540px] bg-[#ffffff] rounded-[24px] px-7 py-9 md:px-10 md:py-11 flex flex-col items-center text-center">
        <img src="{{ asset('asset/images/alert.png') }}" alt="peringatan riset" class="w-16 h-16 md:w-20 object-contain mb-5">

        <h3 class="font-bold text-xl md:text-[26px] text-[#127218] leading-snug mb-8">
            Akun sedang aktif, harap lapor <br class="hidden sm:block"> proktor untuk melakukan <br class="hidden sm:block"> Request Reset token
        </h3>

        <button type="button" id="btnReqlog" class="w-full max-w-[400px] py-3.5 px-6 bg-[#FF0000] hover:bg-[#D90000] active:scale-[0.98] text-[#FFFFFF] font-bold text-base md:text-[20px] rounded-[14px] shadow-md transition-all cursor-pointer mb-4">
            Request Reset Token
        </button>

        <button type="button" id="btnReqbatal" class="w-full max-w-[230px] py-3.5 px-5 bg-[#E9E9E9] hover:bg-[#DCDCDC] active:scale-[0.98] border-2 border-[#000000]/20 text-[#8E8E93] font-bold text-base md:text-[20px] rounded-[14px]  transition-all inline-flex items-center justify-center gap-2.5 cursor-pointer ">
            <svg class="w-5 h-5 stroke-[2.5]" fill="none" stroke="currentCollor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6L12  12"></path>
            </svg>
            <span>Batal/kembali</span>
        </button>
    </div>
</div>