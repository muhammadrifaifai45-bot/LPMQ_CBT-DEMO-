<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <title>
            Pengerjaan Ujian Cbt -Latjnah Pentashihan Mushaf Al-Q'uran
        </title>
        <link rel="icon" type="png" href="{{ asset('asset/images/kemenag_logo.png')}}"/>
        <link rel="preconnect" href="https://googleapis.com" />
        <link rel="preconnect" href="https://gstatic.com" crossorigin />
        <link
            href="https://googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
            rel="stylesheet"
        />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    style="font-family: 'Poppins', sans-serif"
    class="min-h-screen w-full relative flex flex-col justify-between py-6 px-4 overflow-x-hidden"
>
    <div
        id="bggedung"
        data-bg="{{ asset('asset/images/lpmqbuilding.jpeg') }}"
        class="fixed inset-0 bg-cover bg-center z-0"
    ></div>

    <div
        class="fixed inset-0 z-0 opacity-85"
        style="background: linear-gradient(135deg, #127218 10%, #a1f2a6 100%);"
    ></div>

    <div class="relative z-10 w-full flex-1 flex flex-col justify-between">
        <x-exam.headerbar />
        <x-exam.kartupertanyaan />
        <x-exam.footer />
    </div>
    <x-exam.daftarsoal />
    <x-exam.popupexit/>
    <x-exam.confirm-exit />
    <script>
        const bggedung = document.getElementById("bggedung");
        if (bggedung?.dataset.bg) {
            bggedung.style.backgroundImage = `url('${bggedung.dataset.bg}')`;
        }

        // Timer ujian
        let sisaDetik = 5 * 60;
        const eljam = document.getElementById("timerJam");
        const elmenit = document.getElementById("timerMenit");
        const eldetik = document.getElementById("timerDetik");

        const intervalTimer = setInterval(() => {
            const jam = Math.floor(sisaDetik / 3600);
            const menit = Math.floor((sisaDetik % 3600) / 60);
            const detik = sisaDetik % 60;

            if (eljam) eljam.textContent = jam;
            if (elmenit) elmenit.textContent = String(menit).padStart(2, "0");
            if (eldetik) eldetik.textContent = String(detik).padStart(2, "0");

            if (sisaDetik <= 0) {
                clearInterval(intervalTimer);
                window.location.href = "{{ route('login') }}";
            }
            sisaDetik--;
        }, 1000);

        // Modal Daftar Soal
        const btnKembaliKeSoal = document.getElementById("btnKembaliKeSoal");
        const btnDaftarSoal = document.getElementById("btnDaftarSoal");
        const btnCloseModal = document.getElementById("btnCloseModal");
        const modalDaftarSoal = document.getElementById("modalDaftarSoal");

        function tutupModalSoal() {
            modalDaftarSoal?.classList.add("hidden");
            modalDaftarSoal?.classList.remove("flex");
        }

        btnDaftarSoal?.addEventListener("click", () => {
            modalDaftarSoal?.classList.remove("hidden");
            modalDaftarSoal?.classList.add("flex");
        });

        btnKembaliKeSoal?.addEventListener("click", tutupModalSoal);
        btnCloseModal?.addEventListener("click", tutupModalSoal);

        modalDaftarSoal?.addEventListener("click", (e) => {
            if (e.target === modalDaftarSoal) {
                tutupModalSoal();
            }
        });

          
            
        //soal berubah-ubah dumy
            const BankSoalDumyy = [
                {
                    nomor: 1,
                    pertanyaan: "Berapakah Jumlah Keseluruhan zuz Yang terdapat pada kitab suci Al-Qur'an",
                    option: {A: "20 Juzz", B: "45 juz", C: "35juz", D: "30juz"}
                },

                {
                    nomor: 2,
                    pertanyaan: "Lembaga Aapa yang bertanggung Jawab dalam hal Memeriksa dan Mentahsih Mushaf Qur'an",
                    option: {A: "LPMQ", B: "Baznas", C: "BPJH", D: "Lembaga Halal"}
                }
            ];

           //element pop up exit
            const PopUpExit = document.getElementById('PopUpExit');
           
            
            //agar pop exit tampil hanya kondisi true hanya user memencet selesai dia tampil
            let ujianSelesai = true;

             //logic soal berubah rubah (dummy)
            let posisition_soal = 0;
            const JawabanSementara = {};

         const nosoal = document.getElementById('Soalnumber');
         const textSoal = document.getElementById('teksSoal');  
         const optionjawaban = document.getElementById('opsiJwban');

         const buttonsebelum = document.getElementById('btnSebelum');
         const buttonselanjutnya = document.getElementById('btnSelanjutnya');

         const Areasoal = textSoal?.parentElement;
                if(Areasoal){
                    Areasoal.style.transition = "transform 0.25s ease, opacity 0.25s ease";
                }

        function menampilkansoal(index, arah = "kanan"){
            const soal = BankSoalDumyy[index];
             
            if(Areasoal){
                Areasoal.style.opacity = "0";
                Areasoal.style.transform = arah == "kanan" ?  "translateX(-20px)" : "translateX(-20px)";
            }

            setTimeout(() => {
                if(nosoal) nosoal.textContent = soal.nomor ; 
                if(textSoal) textSoal.textContent = soal.pertanyaan;
                if(optionjawaban) {
                    optionjawaban.innerHTML = "";
                    for(const [kode, teks] of Object.entries(soal.option)){
                        const jawabanterpilih =  JawabanSementara[soal.nomor] === kode?  "checked" : "";
                        optionjawaban.innerHTML += `
                        <label class="flex items-center gap-3 cursor-pointer select-none w-fit group">
                        <span class="relative flex items-center justify-center w-4 h-4">
                            <input type="radio" name="jawaban_soal" value="${kode}" ${jawabanterpilih}
                                onchange="JawabanSementara[${soal.nomor}] = '${kode}'"
                                class="peer appearance-none w-4 h-4 rounded-full bg-[#D9D9D9] checked:bg-[#1D9BF0] transition-colors cursor-pointer">
                            <svg class="w-2.5 h-2.5 text-white hidden peer-checked:block pointer-events-none absolute" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                            </svg>
                        </span>
                        <span class="text-sm text-gray-800 group-hover:text-black">${teks}</span>
                    </label>
                    `;
                        
                    }
                }  

                if(buttonsebelum){
                   buttonsebelum.disabled = (index === 0);
                   buttonsebelum.style.opacity = (index === 0) ? "0.5" : "1";
                }

                if(buttonselanjutnya){
                    if(index === BankSoalDumyy.length-1){
                        buttonselanjutnya.style.backgroundColor = "#058C14";
                        buttonselanjutnya.innerHTML = `<span> Selesai Ujian <span/>`;
                    }else{
                        buttonselanjutnya.style.backgroundColor = "#2196F3";
                        buttonselanjutnya.innerHTML = `<span>Soal Berikutnya</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                `;
                    }
                }

                if(Areasoal){
                    Areasoal.style.transform = arah === "kanan" ? "translateX(20px)" : "translateX(-20px)"
                    requestAnimationFrame(()=>{
                        Areasoal.style.opacity = "1";
                        Areasoal.style.transform = "translateX(0)";
                    });
                }


            }, 150);
        }

        buttonsebelum.addEventListener("click", function(){
            if(posisition_soal > 0){
                posisition_soal--;
                menampilkansoal(posisition_soal, "kiri");
            }
        });


        buttonselanjutnya.addEventListener("click", function(){
            if(posisition_soal < BankSoalDumyy.length-1){
                posisition_soal++;
                menampilkansoal(posisition_soal, "kanan");
            }else{ 
                ujianSelesai = true;
                PopUpExit?.classList.remove("hidden");
                PopUpExit?.classList.add('flex')
                // window.location.href = "{{ route('login') }}";
            };
        });

        menampilkansoal(0,"kanan");
            

        const SoalDummy = {
            active: 23,
            terjawab: Array.of(1, 10, 11, 14, 15, 18),
            tidakYakin: Array.of(5, 18, 20),

    };

        function renderStatusSoal() {
            document.querySelectorAll(".soal-item").forEach((btn) => {
                const num = Number(btn.dataset.soal);
                btn.className =
                    "soal-item h-8 rounded-[6px] text-xs font-medium flex items-center justify-center transition-all cursor-pointer select-none";

                if (num === SoalDummy.active) {
                    btn.style.backgroundColor = "#FFFFFF";
                    btn.style.color = "#2196F3";
                    btn.style.border = "2px solid #2196F3";
                    btn.style.fontWeight = "600";
                    btn.style.boxShadow = "0 4px 10px rgba(33, 150, 243, 0.25)";
                } else if (SoalDummy.tidakYakin.includes(num)) {
                    btn.style.backgroundColor = "#EBCB3E";
                    btn.style.color = "#111827";
                    btn.style.border = "none";
                    btn.style.fontWeight = "500";
                    btn.style.boxShadow = "none";
                } else if (SoalDummy.terjawab.includes(num)) {
                    btn.style.backgroundColor = "#058C14";
                    btn.style.color = "#FFFFFF";
                    btn.style.border = "none";
                    btn.style.fontWeight = "500";
                    btn.style.boxShadow = "none";
                } else {
                    btn.style.backgroundColor = "#E9E9E9";
                    btn.style.color = "#1F2937";
                    btn.style.border = "none";
                    btn.style.fontWeight = "500";
                    btn.style.boxShadow = "none";
                }
            });

            const elTerjawab = document.getElementById("countTerjawab");
            const elTidakYakin = document.getElementById("countTidakYakin");
            if (elTerjawab) elTerjawab.textContent = SoalDummy.terjawab.length;
            if (elTidakYakin) elTidakYakin.textContent = SoalDummy.tidakYakin.length;
            
           

        }

        
        // Popup & suara confirm exit
        const btnTidak = document.getElementById('btnTidak');
        const BtnYes = document.getElementById('BtnYes');
        const ConfirmExit = document.getElementById("ConfirmExit");
        const btnBatal = document.getElementById("btnBatal");
        const Btnsetuju = document.getElementById("Btnsetuju");

        function bunyikansuaraExit(teks) {
            if ("speechSynthesis" in window) {
                window.speechSynthesis.cancel();

                const suara = new SpeechSynthesisUtterance(teks);
                suara.lang = "id-ID";
                suara.volume = 1;
                suara.rate = 1;
                window.speechSynthesis.speak(suara);
            }
        }

        function menunjukanpopupkeluar(PesanSuara) {
            ConfirmExit?.classList.remove("hidden");
            ConfirmExit?.classList.add("flex");
            if(PesanSuara) bunyikansuaraExit(PesanSuara);
        }

        let soundUnlocked = false;
        document.addEventListener("click", function () {
            if (!soundUnlocked && "speechSynthesis" in window) {
                const sound = new SpeechSynthesisUtterance("");
                sound.volume = 0;
                window.speechSynthesis.speak(sound);
                soundUnlocked = true;
            }
        }, { once: true });

        document.addEventListener("keydown", function (e) {
            if (
                e.key === "Escape" ||
                (e.altKey && e.key.toLowerCase() === "q") ||
                (e.ctrlKey && e.key.toLowerCase() === "q") ||
                (e.altKey && e.key === "F4")
            ) {
                e.preventDefault();
                menunjukanpopupkeluar("Peringatan! Anda mencoba keluar dari ujian");
            }
        });

        history.pushState(null, null, location.href);
        window.addEventListener("popstate", function () {
            history.pushState(null, null, location.href);
            menunjukanpopupkeluar("Anda tidak diperkenankan kembali masuk ke dalam form ujian jika keluar!");
        });

        btnBatal?.addEventListener("click", function () {
            ConfirmExit?.classList.add("hidden");
            ConfirmExit?.classList.remove("flex");
        });

        Btnsetuju?.addEventListener("click", function () {
            sessionStorage.setItem(  "Peringatan_cbt" ,"Peserta Telah Keluar Dari Sistem Ujian Ini")
            window.location.href = "{{ route('login') }}";
        });

        btnTidak?.addEventListener("click", function(){
            ujianSelesai = false;
            PopUpExit.classList.add("hidden");
            PopUpExit.classList.remove('flex');
        });


        //button jika soal selesai banyak yang belum (validasi pengecekan soal belum biar kalo ada yang belum di  kerjakan redirect ke id soal yang belum) sama ke popup succes
        BtnYes?.addEventListener("click", function(){
            PopUpExit?.classList.add("hidden");
            PopUpExit?.classList.remove('flex');
        //    sessionStorage.setItem("Peringatan_cbt", "Terimakasih Ujian telah selesai seluruh jawaban anda telah tersimpan");
         
           window.location.href = "{{ route('ujian.succes') }}";
        });

        




        renderStatusSoal();
    </script>
</body>
</html>