<div class="w-full h-full flex flex-col justify-center items-center px-8 md:px-12 py-6 bg-[#FBF9F9]">
    <form action="#" method="POST" class="w-full max-w-[360px] space-y-2.5">
        @csrf

        <x-ui.input name="kode_nik" label="Kode Nik" required />
        <x-ui.input name="nama_peserta" label="Nama Peserta" required/>

        <x-ui.input name="kriteria_ujian" label="Kriteria Ujian" required/>

         <x-ui.input type="date" name="tanggal_lahir" label="Tanggal Lahir" required/>



        <div class="w-full">
            <label for="jenis_kelamin" class="block text-[11px] font-medium text-gray-800 mb-1">Jenis Kelamin</label>
            <select name="jenis_kelamin" id="jenis_kelamin" class="w-full px-3.5 py-2 text-xs text-gray-800 bg-[#F3F3F3] border border-gray-400/80 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#1B682D] fouc:bg-white transition-all">
            <option value="" disabled selected>Pilih Jenis Kelamin</option>
            <option value="L">Laki-Laki</option>
            <option value="P">Perempuan</option>
            </select>

        </div>

        <div class="py1.5">
            <hr class="border-gray-30">
        </div>

        <div class="pb-1">
            <x-ui.input type="password" name="konfirmasi_token"  placeholder="Masukan Token" required/>
        </div>

        <x-ui.button type="submit">
            Submit
        </x-ui.button>
        
    </form>
</div>