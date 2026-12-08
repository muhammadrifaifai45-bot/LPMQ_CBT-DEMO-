<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lajnah Pentahsihan Al-Qur'an</title>
    <link rel="icon" type="image/png" href="{{ asset('asset/images/kemenag_logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: 'Poppins', sans-serif" class="min-h-screen w-full relative flex items-center justify-center p-4 overflow-x-hidden">
    <div class="fixed inset-0 bg-cover bg-center" style="background-image: url({{ asset('asset/images/lpmqbuilding.jpeg') }});"></div>
    {{-- Gradient Class --}}
    <div class="fixed inset-0 opacity-85" style="background: linear-gradient(135deg, #127218 10%, #A1F2A6 100%);"></div>

    {{-- Main Card utama --}}
    <main class="relative z-10 w-full max-w-[1040px] min-h-[560px] bg-[#FBF9F9] rounded-[30px] shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">
        <div id="LeftButtom" class="w-full h-full transition-all duration-700 ease-in-out opacity-100 scale-100">
            <x-auth.formauthen />
        </div>

        <div id="RightButtom" class="w-full h-full transition-all duration-700 ease-in-out opacity-0 pointer-events-none scale-95 flex items-center justify-center p-8">
            <x-auth.formvalidation />
        </div>

        <div id="Swipe" class="hidden md:block absolute top-0 left-0 w-1/2 h-full z-20 transition-all duration-700 ease-in-out shadow-xl translate-x-full rounded-l-[30px]">
            <x-auth.swippe-banner :jadwalAktif="$jadwalAktif" />
        </div>
    </main>

    
    <x-auth.confirm-yakinatautidak/>
    <x-auth.popupriset/>

    <script>
        const formauthen = document.getElementById('formauthen');
        const formValidasiPeserta = document.getElementById('formValidasiPeserta');
        const confirmvalidation = document.getElementById('PopUpSetujuAtauTidak');
        const buttonsetuju = document.getElementById('BtnMulaiConfirm');
        const buttonkembali = document.getElementById('BtnKembaliConfirm');
        const LeftButtom = document.getElementById('LeftButtom');
        const RightButtom = document.getElementById('RightButtom');
        const Swipe = document.getElementById('Swipe');
        const bannerTextLogin = document.getElementById('bannerTextLogin');
        const bannerTextLogin2 = document.getElementById('bannerTextLogin2');
        const popupriset = document.getElementById('Popupriset');
        const buttonriset = document.getElementById('btnReqlog');
        const btnbtlriset = document.getElementById('btnReqbatal');
           
        const alerterror = document.getElementById('AlertError');


        
        btnbtlriset?.addEventListener('click', function(){
                    popupriset?.classList.add('hidden');
                    popupriset?.classList.remove('flex');
                });

                buttonriset?.addEventListener('click', function(){
                    alert("Permintaan Token telah terkirim harap tunggu 1-5 menit. atau lapor proktor");
                    popupriset?.classList.add('hidden');
                    popupriset?.classList.remove('flex');
                })


        formauthen?.addEventListener('submit', async function(e) {
            e.preventDefault();

            //LOGIC Auth
            alerterror?.classList.add('hidden');

            const formData = new FormData(formauthen);
            try{
                const response = await fetch("{{ (route('peserta.cek-login')) }}",{
                    method: "POST",
                    headers: {
                        "Accept": "application/json"
                    },
                    body: formData
                });

                const hasil = await response.json();
                
                //function cek status login atau pw salah
                if(!response.ok || !hasil.success){
                    if(response.status === 403){
                           popupriset?.classList.remove('hidden');
                           popupriset?.classList.add('flex');
                           return;
                    }
                    if(alerterror){
                        alerterror.textContent = hasil.message || "Email atau password tidak sesuai!";
                        alerterror.classList.remove('hidden');
                    }
                    return
                }

              
                if(hasil.peserta){
                    const inputNik = document.querySelector('#formValidasiPeserta input[name="kode_nik"]');
                    const inputname = document.querySelector('#formValidasiPeserta input[name="nama_peserta"]');
                    const ttl = document.querySelector('#formValidasiPeserta input[name="tanggal_lahir"]');
                   
                    if(inputNik) inputNik.value = hasil.peserta.nik || '';
                    if(inputname) inputname.value = hasil.peserta.nama || '';
                    

                    if(ttl && hasil.peserta.tanggal_lahir){
                        ttl.value = hasil.peserta.tanggal_lahir.substring(0, 10);
                    }

                    if(hasil.peserta.jenis_kelamin){
                         const jenkel =  document.querySelector(`#formValidasiPeserta input[name="jenis_kelamin"][value="${hasil.peserta.jenis_kelamin}"]`);
                         if(jenkel) jenkel.checked = true;
                    }
                }



               


            Swipe?.classList.remove('translate-x-full', 'rounded-l-[30px]');
            Swipe?.classList.add('translate-x-0', 'rounded-r-[30px]');

            LeftButtom?.classList.replace('opacity-100', 'opacity-0');
            LeftButtom?.classList.replace('scale-100', 'scale-95');
            LeftButtom?.classList.add('pointer-events-none');

            RightButtom?.classList.replace('opacity-0', 'opacity-100');
            RightButtom?.classList.replace('scale-95', 'scale-100');
            RightButtom?.classList.remove('pointer-events-none');

            bannerTextLogin?.classList.add('hidden', 'opacity-0');
            bannerTextLogin2?.classList.remove('hidden');
            setTimeout(() => bannerTextLogin2?.classList.remove('opacity-0'), 50);

            }catch(error){
                if(alerterror){
                    alerterror.textContent = "gagal terhubung";
                    alerterror.classList.remove('hidden');
                }
            }
        
        });

        const Peringatan_cbt = sessionStorage.getItem("Peringatan_cbt")

        if(Peringatan_cbt){
            sessionStorage.removeItem("Peringatan_cbt");

            if("speechSynthesis" in window){
                let percobaan = 0;

              const ceksound = setInterval(()=>{
                const daftarsound = window.speechSynthesis.getVoices();

                const soundindo = daftarsound.find(
                    (v) => v.lang === "id-ID" || v.lang === "id_ID" || v.name.toLowerCase().includes("indonesia")
                );

                if(soundindo || percobaan >=10){
                    clearInterval(ceksound);

                    window.speechSynthesis.cancel();
                    const soundkeluar = new SpeechSynthesisUtterance(Peringatan_cbt);
                    soundkeluar.lang = "id-ID";
                    soundkeluar.volume = 1;
                    soundkeluar.rate = 1;

                    if(soundindo){
                        soundkeluar.voice =soundindo
                    }

                    window.speechSynthesis.speak(soundkeluar);
                }

                percobaan ++;
              }, 100);
            }

            
        }

        formValidasiPeserta?.addEventListener('submit', function(e) {
            e.preventDefault();
            confirmvalidation.classList.remove('hidden');
            confirmvalidation.classList.add('flex');

            const formData = new FormData(formValidasiPeserta);
            sessionStorage.setItem('peserta_validasi', JSON.stringify({
                tanggal_lahir: formData.get('tanggal_lahir'),
                jenis_kelamin: formData.get('jenis_kelamin'),
                konfirmasi_token: formData.get('konfirmasi_token')
            }));

            confirmvalidation?.classList.remove('hidden');
            confirmvalidation?.classList.add('flex');
         
        });

        //function method untuk pop up kembali ketika action atau cta di click
        buttonkembali?.addEventListener('click', function(){
            confirmvalidation.classList.add('hidden');
            confirmvalidation.classList.remove('flex');
        });

        buttonsetuju?.addEventListener('click', async function(){
            const formData= new FormData(formValidasiPeserta);

            try{
                const response = await fetch("{{ route('peserta.simpanvalidasi') }}",{
                    method: "POST",
                    headers: {
                        "Accept":"application/json"
                    },
                    body: formData
                });
                const hasil = await response.json();
                
                if(response.ok && hasil.success){
                    window.location.href = hasil.redirect;
                }else{
                    alert(hasil.message || "validasi gagal, silahkan periksa kembali data anda");
                }
            }catch(error){
                alert("Gagal terhubung ke server");
            }
        });
    </script>
</body>
</html>