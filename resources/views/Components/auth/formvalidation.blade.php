<div class="w-full h-full flex flex-col justify-center items-center px-8 md:px-12 py-6 bg-[#FBF9F9]">
    <form id="formValidasiPeserta" class="w-full max-w-[360px] space-y-2.5">
        @csrf

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-700">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <x-ui.input name="kode_nip" label="NIP" required />
        <x-ui.input name="nama_peserta" label="NAMA PESERTA" required />
        <x-ui.input name="jabatan" label="JABATAN" required />
        <x-ui.input name="unit_kerja" label="UNIT KERJA" required />

        <div class="w-full pt-0.5">
            <span class="block text-[11px] font-medium text-gray-800 mb-1.5">Jenis Kelamin</span>

            <div class="flex items-center gap-6">
                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <span class="relative flex items-center justify-center w-4 h-4">
                        <input
                            type="radio"
                            name="jenis_kelamin"
                            value="L"
                            required
                            class="peer appearance-none w-4 h-4 rounded-full bg-[#D9D9D9] checked:bg-[#1D9BF0] transition-colors cursor-pointer"
                        >
                        <svg class="w-2.5 h-2.5 text-white hidden peer-checked:block pointer-events-none absolute" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <span class="text-xs text-gray-500">Laki-Laki</span>
                </label>

                <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                    <span class="relative flex items-center justify-center w-4 h-4">
                        <input
                            type="radio"
                            name="jenis_kelamin"
                            value="P"
                            required
                            class="peer appearance-none w-4 h-4 rounded-full bg-[#D9D9D9] checked:bg-[#1D9BF0] transition-colors cursor-pointer"
                        >
                        <svg class="w-2.5 h-2.5 text-white hidden peer-checked:block pointer-events-none absolute" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </span>
                    <span class="text-xs text-gray-500">Perempuan</span>
                </label>
            </div>
        </div>

        <div class="pb-1">
            <x-ui.input type="text" name="konfirmasi_token" placeholder="Masukan Token" required />
        </div>

        <x-ui.button type="submit">
            Submit
        </x-ui.button>
    </form>
</div>