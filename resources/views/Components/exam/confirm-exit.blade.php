<div id="ConfirmExit" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div style="box-shadow: 0px 4px 13.9px 0px rgba(0, 0, 0, 0.25);"
        class="relative flex min-h-[400px] w-full max-w-[550px] flex-col items-center justify-center rounded-[30px] bg-[#FFFFFF] p-8 text-center md:p-12">
        <img src="{{ asset('asset/images/alert.png') }}" alt="peringatan" class="mb-6 h-28 w-28 object-contain">

        <h2 class="mb-10 text-2xl font-bold leading-snug text-[#058C14] md:text-[26px]">
            Apakah Kamu Yakin Ingin Akhiri <br> Ujian Ini?
        </h2>

        <div class="flex w-full items-center justify-center gap-6">
            <button type="button" id="btnBatal"
                class="w-[150px] cursor-pointer rounded-lg bg-[#FF0000] py-3 text-base font-bold text-white shadow-sm transition-all hover:bg-[#D90000] active:scale-[0.98]">
                No
            </button>

            <button type="button" id="Btnsetuju"
                class="w-[150px] cursor-pointer rounded-lg bg-[#058C14] py-3 text-base font-bold text-white shadow-sm transition-all hover:bg-[#047310] active:scale-[0.98]">
                Yes
            </button>
        </div>
    </div>
</div>