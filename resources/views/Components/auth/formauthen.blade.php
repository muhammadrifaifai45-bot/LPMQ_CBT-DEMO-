<div class="w-full h-full flex flex-col justify-center items-center px-8 md:px-14 py-12 bg-[#FBF9F9]">
    <img src="{{ asset('asset/images/kemenag_logo.png') }}" alt="Logo Kemenag" class="w-16 h-16 object-contain mb-4">

    <h2 class="text-center text-gray-900 font-semibold text-lg md:text-[20px] leading-snug mb-8">
        Masuk Dan Verifikasi Dengan<br>akun yang telah terdaftar
    </h2>

    <div id="AlertError" class="hidden w-full max-w-[340px] mb-4 px-4 py-2.5 rounded-lg bg-red-200 border border-red-400 text-red-700 text-xs font-medium text-center">
    </div>

    <form id="formauthen" class="w-full max-w-[340px] space-y-4">
        @csrf
        <div>
            <x-ui.input type="email" name="email_peserta" placeholder="Email Peserta" required />
        </div>

        <div>
            <x-ui.input type="password" name="password" placeholder="Password Peserta" required />
        </div>

        <div class="flex items-center pt-0.5 pb-2">
            <input id="remember_me" type="checkbox" name="remember" class="w-3.5 h-3.5 text-[#138A1E] bg-white border-gray-400 rounded focus:ring-[#138A1E] cursor-pointer">
            <label for="remember_me" class="ml-2 text-xs font-medium text-gray-800 cursor-pointer select-none">Remember Me</label>
        </div>

        <x-ui.button type="submit">
            Masuk
        </x-ui.button>
    </form>
</div>
