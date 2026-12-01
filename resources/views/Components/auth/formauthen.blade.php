<div class="w-full h-full flex flex-col justify-center items-center px-8 md:px-14 py-12 bg-[#FBF9F9]" >
    <img src="{{ asset('asset/images/kemenag_logo.png') }}" alt="Kemenag Logo">

    <h2 class="text-center text-gray-900 font-semibold text-lg md:text-[20px] leading-snug mb-8">
        Masuk Dan verifikasi Dengan  <br> Akun yang telah terdaftar
    </h2>

    <form id="formLogin" class="w-full max-w-[340px] space-y-4">
        <div>
            <x-ui.input name="nomor_Peserta" placeholder = "nomor peserta" required></x-ui.input>
        </div>
        
        <div>
            <x-ui.input type="password" placeholder= "Password" required></x-ui.input>
        </div>


        {{-- remember me components --}}

        <div class="flex items-center pt-0.5 pb-2">
            <input id="remember_me" type="checkbox" name="Remember" class="w-3.5 h-3.5 text-[#138A1E] bg-white border-gray-400 rounded focus:ring-[#138A1E] cursor-pointer">
            <label for="remember_me" class="ml-2 text-xs font-medium text-gray-800 cursor-pointer select-none">Remember Me</label>
        </div>

        <div>
            <x-ui.button type="submit">
                Masuk
            </x-ui.button>
        </div>
    </form>


</div>