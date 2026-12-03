<div id="ConfirmExit" class="fixed inset-0 z-50 hidden  items-center justify-center p-4 bg-black/40 transition-opacity">
    <div style="box-shadow: 0px 4px 13.9px 0px rgba(0, 00.25);" class="bg-[#FFFFFF] w-full max-w-[659px] min-h-[460px] rounded-[36px] p-8 md:p-12 flex flex-col items-center justify-center text-center relative">
        <img src="{{ asset('asset/images/alert.jpeg') }}" alt="peringatan" class="w-24 h-24 object-contain mb-6">
        <h2 class="font-bold text-2xlq md:text-[32px] text-[#058C14] leading-snug mb-10">
            Apakah Kamu Yakin Ingin akhiri <br> Ujian Ini?
    <div style="box-shadow: 0px 4px 13.9px 0px rgba(0, 00.25);" class="bg-[#FFFFFF] w-full max-w-[550px] min-h-[400px] rounded-[30px] p-8 md:p-12 flex flex-col items-center justify-center text-center relative">
        <img src="{{ asset('asset/images/alert.png') }}" alt="peringatan" class="w-30 h-30 object-contain mb-6">
        <h2 class="font-bold text-2xl md:text-[26px] text-[#058C14] leading-snug mb-10">
            Apakah Kamu Yakin Ingin Akhiri <br> Ujian Ini?
        </h2>

        <div class="flex items-center justify-center gap-6 w-full">
            <button type="button" id="btnBatal" class="w-[150px] py-3 bg-[#FF0000] hover:bg-[#D90000] active:scale-[0.98] text-white font-bold text-base rounded-lg shadow-sm transition-all cursor-pointer">
                No
            </button>

            <button type="button" id="Btnsetuju" class="w-[150px] py-3 bg-[#058C14] hover:bg-[#047310] active:scale-[0.98] text-white font-bold text-base rounded-lg shadow-sm transition-all cursor-pointer">
                Yes
            </button>

        </div>
    </div>
</div>