<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pengerjaan Ujian CBT - LPMQ</title>

    <link rel="icon" type="image/png" href="{{ asset('asset/images/kemenag_logo.png') }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body style="font-family: 'Poppins', sans-serif"
    class="min-h-screen w-full relative flex flex-col justify-between py-6 px-4 overflow-x-hidden">
    <div id="bggedung" data-bg="{{ asset('asset/images/lpmqbuilding.jpeg') }}"
        class="fixed inset-0 bg-cover bg-center z-0"></div>

    <div class="fixed inset-0 z-0 opacity-85" style="background: linear-gradient(135deg, #127218 10%, #a1f2a6 100%);">
    </div>

    <div class="relative z-10 w-full flex-1 flex flex-col justify-between">
        <x-exam.headerbar />

        <div class="w-[96%] max-w-[1520px]  mx-auto my-auto">
            <div
                class="w-full bg-white rounded-[24px] shadow-xl flex flex-col lg:flex-row items-stretch overflow-hidden min-h-[680px] lg:min-h-[72vh]">

                <div class="flex-1 p-7 md:p-11 flex flex-col justify-between min-h-[400px]">
                    <x-exam.kartupertanyaan />
                    <div class="w-full mt-4 flex items-center justify-start">
                        <label class="inline-flex items-center justify-center gap-2.5 px-5 py-2 bg-[#FACC15] hover:bg-[#EAB308] active:scale-[0.98] text-gray-900 font-semibold text-xs md:text-sm rounded-xl shadow-sm transition-all cursor-pointer select-none">
                            <input type="checkbox" id="checkTidakYakin" class="w-4 h-4 rounded border-gray-400 text-amber-600 focus:ring-amber-500 cursor-pointer">
                            <span>Tidak Yakin</span>
                        </label>
                    </div>
                </div>

                <x-exam.daftarsoal />

            </div>
        </div>

        <x-exam.footer />
    </div>


    <x-exam.popupexit />
    <x-exam.confirm-exit />
    <x-exam.validationselesai />
    <x-exam.popup-kategori />
    <x-exam.popupwaktuhabis />
    <x-exam.popupwaktu5menit/>

    <script>
        // ==========================================
        // PENGATURAN AWAL
        // ==========================================

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            .getAttribute('content');

        const bggedung = document.getElementById("bggedung");

        if (bggedung?.dataset.bg) {
            bggedung.style.backgroundImage =
                `url('${bggedung.dataset.bg}')`;
        }

        function normalisasiKunci(rawKunci) {
            if (Array.isArray(rawKunci)) {
                return rawKunci
                    .map((item) => String(item).trim().toUpperCase())
                    .filter(Boolean);
            }

            if (typeof rawKunci === "string" && rawKunci.trim() !== "") {
                try {
                    const parsed = JSON.parse(rawKunci);
                    if (Array.isArray(parsed)) {
                        return parsed
                            .map((item) => String(item).trim().toUpperCase())
                            .filter(Boolean);
                    }
                } catch (e) {}

                return rawKunci
                    .split(",")
                    .map((item) => item.trim().toUpperCase())
                    .filter(Boolean);
            }

            return [];
        }

        function sudahMenjawabPG(nilai) {
            if (Array.isArray(nilai)) {
                return nilai.length > 0;
            }
            return nilai !== undefined && nilai !== null && String(nilai).trim() !== "";
        }

        function sudahMenjawabSoal(soal, tipeSection = null) {
            if (!soal) return false;
            const tipe = tipeSection || soal.tipe || "pg";

            if (tipe === "essay") {
                const teks = JawabanEssaySementara[soal.id];
                return teks !== undefined && teks !== null && String(teks).trim() !== "";
            }

            return sudahMenjawabPG(JawabanSementara[soal.id]);
        }

        let BankSoal = [];
        let sectionsData = [];
        let currentSectionIndex = 0;

        function setAktifSection(sectionIndex, arah = "kanan", targetIndex = 0) {
            const section = sectionsData[sectionIndex];
            if (!section || !Array.isArray(section.soals)) return;

            currentSectionIndex = sectionIndex;

            BankSoal = section.soals.map((soal, index) => {
                const kunciList = normalisasiKunci(soal.kunci_jawaban ?? soal.kunci);

                return {
                    id: soal.id,
                    tipe: section.tipe || "pg",
                    isMultiple: kunciList.length > 1,
                    kategori: section.nama_kategori || soal.kategori || "",
                    nomor: index + 1,
                    pertanyaan: soal.pertanyaan,
                    gambar_url: soal.gambar_url || null,
                    deskripsi_gambar: soal.deskripsi_gambar || "",
                    option: {
                        A: soal.opsi_a,
                        B: soal.opsi_b,
                        C: soal.opsi_c,
                        D: soal.opsi_d
                    }
                };
            });

            if (targetIndex === "last") {
                posisition_soal = Math.max(0, BankSoal.length - 1);
            } else {
                posisition_soal = Math.min(
                    Math.max(0, targetIndex),
                    Math.max(0, BankSoal.length - 1)
                );
            }

            const elTotal = document.getElementById("countTotal");
            if (elTotal) {
                elTotal.textContent = BankSoal.length;
            }

            buatDaftarSoal();
            menampilkansoal(posisition_soal, arah);
        }

        let JawabanSementara = {};
        let posisition_soal = 0;
        let sisaDetik = 0;
        let intervalTimer = null;
        let sedangSubmit = false;

        const STORAGE_KEY = `cbt_jawaban_{{ $peserta->id ?? 'peserta' }}_{{ $jadwal->id ?? ($jadwal_id ?? 'jadwal') }}`;
        const RAGU_KEY = `cbt_ragu_{{ $peserta->id ?? 'peserta' }}_{{ $jadwal->id ?? 'jadwal' }}`;
        const ESSAY_KEY = `cbt_essay_{{ $peserta->id ?? 'peserta' }}_{{ $jadwal->id ?? 'jadwal' }}`;

        function simpanKeLocal() {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(JawabanSementara));
            localStorage.setItem(RAGU_KEY, JSON.stringify(TidakYakinSementara));
            localStorage.setItem(ESSAY_KEY, JSON.stringify(JawabanEssaySementara));
        }

        function recoverFromLocal() {
            try {
                const savedJawaban = JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
                const savedRagu = JSON.parse(localStorage.getItem(RAGU_KEY) || '{}');
                const savedEssay = JSON.parse(localStorage.getItem(ESSAY_KEY) || '{}');
                Object.assign(JawabanSementara, savedJawaban);
                Object.assign(JawabanEssaySementara, savedEssay);
                Object.assign(TidakYakinSementara, savedRagu);
            } catch (e) {
                console.error("Gagal Membaca localStorage:", e);
            }
        }


        // menyimpan jawaban essay
        let JawabanEssaySementara = {};

        // mengubah element berdasarkan id menjadi parameter javascript
        const areaJawabanEssay = document.getElementById('areaJawabanEssay');
        const inputJawabanEssay = document.getElementById('inputJawabanEssay');
        const statusSimpanEssay = document.getElementById('statusSimpanEssay');
        const badgeTipeSoal = document.getElementById('badgeTipeSoal');

        let timerAutoSaveEssay = null;

        // function saat menginput jawaban peserta
        inputJawabanEssay?.addEventListener("input", function() {
            const SoalAktif = BankSoal[posisition_soal];
            if (!SoalAktif || SoalAktif.tipe !== "essay") return;

            const teksJawaban = this.value;

            if (teksJawaban.trim() !== "") {
                JawabanEssaySementara[SoalAktif.id] = teksJawaban;
            } else {
                delete JawabanEssaySementara[SoalAktif.id];
            }
            renderStatusSoal();

            if (statusSimpanEssay) {
                statusSimpanEssay.textContent = "Menyimpan Secara otomatis...";
                statusSimpanEssay.className = "text-xs font-medium text-amber-600";
            }

            clearTimeout(timerAutoSaveEssay);

            timerAutoSaveEssay = setTimeout(async () => {
                try {
                    const response = await fetch("{{ route('ujian.simpan-essay') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": csrfToken
                        },
                        body: JSON.stringify({
                            pertanyaan: SoalAktif.pertanyaan,
                            kategori: SoalAktif.kategori || "",
                            jawaban: teksJawaban
                        })
                    });

                    if (response.ok && statusSimpanEssay) {
                        statusSimpanEssay.textContent = "Tersimpan Otomatis";
                        statusSimpanEssay.className = "text-xs font-semibold text-[#058C14]";
                    }
                } catch (error) {
                    if (statusSimpanEssay) {
                        statusSimpanEssay.textContent = "Gagal Menyimpan otomatis";
                        statusSimpanEssay.className = "text-xs font-medium text-red-600";
                    }
                }
            }, 800);
        });
        const nosoal = document.getElementById('Soalnumber');
        const textSoal = document.getElementById('teksSoal');
        const gambarSoalContainer = document.createElement("div");
        gambarSoalContainer.className =
             "mt-4 mb-5 flex flex-col items-center gap-2";

        textSoal?.insertAdjacentElement("beforebegin", gambarSoalContainer);
        const optionjawaban = document.getElementById('opsiJwban');
         //paramether untuk menyimpan elemnt button selesai agar menjadi dom
         const btnDoneUjian = document.getElementById('btnDoneUjian')
        const buttonsebelum = document.getElementById('btnSebelum');
        const buttonselanjutnya = document.getElementById('btnSelanjutnya');

        const PopUpExit = document.getElementById('PopUpExit');

        const eljam = document.getElementById("timerJam");
        const elmenit = document.getElementById("timerMenit");
        const eldetik = document.getElementById("timerDetik");

        const Areasoal = textSoal?.parentElement;

        if (Areasoal) {
            Areasoal.style.transition =
                "transform 0.25s ease, opacity 0.25s ease";
        }

        // ==========================================
        // MEMULAI UJIAN DARI DATABASE
        // ==========================================

        async function mulaiUjian() {
            try {
                const response = await fetch(
                    "{{ route('ujian.mulai') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": csrfToken
                        },
                        body: JSON.stringify({})
                    }
                );

                const data = await response.json();

                if (!response.ok || !data.success) {
                    alert(data.message || "Gagal memulai ujian.");
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                // untuk mengecek nilai true/false pada peserta tunaentra
                ModeTunaNetra = Boolean(data.jadwal?.tunantra);


                sectionsData = Array.isArray(data.sections) && data.sections.length > 0 ?
                    data.sections :
                    [{
                        nama_kategori: "UTAMA",
                        tipe: "pg",
                        soals: data.soals || []
                    }];

                if (Array.isArray(data.soal_essays) && data.soal_essays.length > 0) {
                    data.soal_essays.forEach((essay) => {
                        if (essay.jawaban_lama && essay.jawaban_lama.trim() !== "") {
                            JawabanEssaySementara[essay.id] = essay.jawaban_lama;
                        }
                    });

                    sectionsData.push({
                        nama_kategori: "ESSAY",
                        tipe: "essay",
                        soals: data.soal_essays
                    });
                }

                const totalSemuaSoal = sectionsData.reduce(
                    (sum, sec) => sum + (sec.soals?.length || 0),
                    0
                );

                if (totalSemuaSoal === 0) {
                    alert("Soal Ujian belum Tersedia");
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                // sisaDetik = Number(data.jadwal.durasi) * 60;

                // if (!Number.isFinite(sisaDetik) || sisaDetik <= 0) {
                //     sisaDetik = 5 * 60;
                // }

                // 
                if (data.jadwal.sisa_detik !== undefined && data.jadwal.sisa_detik !== null) {
                    sisaDetik = Number(data.jadwal.sisa_detik);
                } else {
                    sisaDetik = Number(data.jadwal.durasi) * 60;
                }

                // jika waktu habis maka sistem otomatis menyimpan jawaban dan langsung terkirim
                if (!Number.isFinite(sisaDetik) || sisaDetik <= 0) {
                    sisaDetik = 0;
                    tampilkanWaktu();
                    TampilkanWaktuHabis();
                    return;
                }

                recoverFromLocal();
                setAktifSection(0, "kanan");

                // pengkondisian jika user adalah tunantera maka suara panduan awal seblum masuk ke soal ujian berjalan (true)
                if (ModeTunaNetra) {
                    // mengaktifkan timer tertahan
                    timeTertahanTunaNetra = true;
                    tampilkanWaktu();

                    const PanduanAwal = "Selamat Datang di ujian internal LPMQ berbabis cbt." +
                        "Berikut panduan menggunakan tombol: Tekan angka satu untuk membacakan sekaligus memilih jawaban opsi A, angka 2  untuk membacakan sekaligus memilih jawaban opsi b, angka 3 untuk membacakan sekaligus memilih jawaban opsi c, Angka 4 untuk membacakan sekaligus memilih jawaban opsi d" +
                        "Tekan tompol spasi pada bagian bawah keyboard untuk membacakan ulang soal yang tersedia." +
                        "Tekan panah kanan untuk soal berikutnya, dan tekan panah kiri  untuk soal sebelumnnya, Serta tekan tombol R untuk menandai jawaban yang mungkin masih ragu ragu";
                    BacakanSoalLengkap(PanduanAwal);
                }else{
                   mulaiTimer();
                }

            } catch (error) {
                console.error("Kesalahan memulai ujian:", error);
                alert("Terjadi kesalahan saat menghubungkan ke server.");
            }
        }
        // ==========================================
        // MENAMPILKAN SOAL
        // ==========================================

        function menampilkansoal(index, arah = "kanan") {
            const urutanAngka = {
                A: "1",
                B: "2",
                C: "3",
                D: "4"
            };

            if (!BankSoal[index]) return;
            const soal = BankSoal[index];

            if (cbgayakin) {
                cbgayakin.checked = Boolean(TidakYakinSementara[soal.id]);
            }

            if (Areasoal) {
                Areasoal.style.opacity = "0";
                Areasoal.style.transform =
                    arah === "kanan" ?
                    "translateX(-20px)" :
                    "translateX(20px)";
            }

            setTimeout(() => {
                if (nosoal) {
                    nosoal.textContent = soal.nomor;
                }

                if (textSoal) {
                    textSoal.textContent = soal.pertanyaan;
                }

                if (gambarSoalContainer) {
                    gambarSoalContainer.innerHTML = "";

                    if (soal.gambar_url) {
                    const img = document.createElement("img");

                    img.src = soal.gambar_url;
                    img.alt = soal.deskripsi_gambar || "Gambar soal";
                    img.className =
                        "max-w-full max-h-[420px] object-contain rounded-lg";

                    gambarSoalContainer.appendChild(img);

                    if (soal.deskripsi_gambar) {
                       const caption = document.createElement("p");
                       caption.textContent = soal.deskripsi_gambar;
                       caption.className =
                           "text-sm text-gray-600 text-center";

                       gambarSoalContainer.appendChild(caption);
                    }
                }
           }
                

                if (soal.tipe == "essay") {
                    optionjawaban?.classList.add("hidden");
                    areaJawabanEssay?.classList.remove("hidden");

                    if (badgeTipeSoal) {
                        badgeTipeSoal.textContent = "Essay";
                        badgeTipeSoal.className =
                            "px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold";
                    }

                    const tekstersimpan = JawabanEssaySementara[soal.id] || "";
                    if (inputJawabanEssay) inputJawabanEssay.value = tekstersimpan;

                    if (statusSimpanEssay) {
                        statusSimpanEssay.textContent = tekstersimpan ? "Tersimpan Otomatis" :
                            "ketik jawaban untuk menyimpan";
                        statusSimpanEssay.className = tekstersimpan ? "text-xs font-semibold text-[#058C14]" :
                            "text-xs font-medium text-gray-400";
                    }
                } else {
                    areaJawabanEssay?.classList.add("hidden");
                    optionjawaban?.classList.remove("hidden");

                    if (badgeTipeSoal) {
                        badgeTipeSoal.textContent = soal.isMultiple ? "Pilihan Ganda (Multiple)" : "Pilihan Ganda";
                        badgeTipeSoal.className =
                            "px-3 py-1 rounded-full bg-green-100 text-[#127218] text-xs font-bold";
                    }
                }

                if (optionjawaban) {
                    optionjawaban.innerHTML = "";

                    for (const [kode, teks] of Object.entries(soal.option)) {
                        const label = document.createElement("label")
                        //   agar suara aktif saat mouse melwati label pilihan jawaban ya                        
                        label.addEventListener("mouseenter", () => {
                            bacakanSuara(`Pilihan ${urutanAngka[kode]}, ${kode}:${teks}`);
                        });


                        label.className =
                            "flex items-center gap-3 cursor-pointer select-none w-fit group";

                        const wrapper = document.createElement("span");

                        wrapper.className =
                            "relative flex items-center justify-center w-4 h-4";

                        const input = document.createElement("input");

                        input.type = soal.isMultiple ? "checkbox" : "radio";
                        input.name = soal.isMultiple ? `jawaban_soal_${soal.id}[]` : "jawaban_soal";
                        input.value = kode;

                        const tersimpan = JawabanSementara[soal.id];

                        if (soal.isMultiple) {
                            const arrJawaban = Array.isArray(tersimpan) ? tersimpan : [];
                            input.checked = arrJawaban.includes(kode);
                            input.className =
                                "peer appearance-none w-4 h-4 rounded bg-[#D9D9D9] checked:bg-[#1D9BF0] transition-colors cursor-pointer";

                            input.addEventListener("change", () => {
                                lepaskanJedaTimerTunanetra();
                                const sekarang = Array.isArray(JawabanSementara[soal.id]) ?
                                    [...JawabanSementara[soal.id]] :
                                    [];

                                if (input.checked) {
                                    if (!sekarang.includes(kode)) sekarang.push(kode);
                                } else {
                                    const idx = sekarang.indexOf(kode);
                                    if (idx > -1) sekarang.splice(idx, 1);
                                }

                                if (sekarang.length > 0) {
                                    JawabanSementara[soal.id] = sekarang;
                                } else {
                                    delete JawabanSementara[soal.id];
                                }

                                simpanKeLocal();
                                renderStatusSoal();
                            });
                        } else {
                            input.checked = tersimpan === kode;
                            input.className =
                                "peer appearance-none w-4 h-4 rounded-full bg-[#D9D9D9] checked:bg-[#1D9BF0] transition-colors cursor-pointer";

                            input.addEventListener("change", () => {
                                lepaskanJedaTimerTunanetra();
                                JawabanSementara[soal.id] = kode;
                                simpanKeLocal();
                                renderStatusSoal();
                                bacakanSuara(
                                    `Anda memilih jawaban ${urutanAngka[kode]}, ${kode}: ${teks}. Tekan panah kanan untuk ke soal berikutnya`
                                    )
                            });
                        }

                        const svg = document.createElementNS(
                            "http://www.w3.org/2000/svg",
                            "svg"
                        );

                        svg.setAttribute("class",
                            "w-2.5 h-2.5 text-white hidden peer-checked:block pointer-events-none absolute"
                        );

                        svg.setAttribute("viewBox", "0 0 20 20");
                        svg.setAttribute("fill", "currentColor");

                        const path = document.createElementNS(
                            "http://www.w3.org/2000/svg",
                            "path"
                        );

                        path.setAttribute("fill-rule", "evenodd");
                        path.setAttribute(
                            "d",
                            "M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                        );

                        path.setAttribute("clip-rule", "evenodd");

                        svg.appendChild(path);

                        wrapper.appendChild(input);
                        wrapper.appendChild(svg);

                        const teksJawaban = document.createElement("span");

                        teksJawaban.className =
                            "text-sm text-gray-800 group-hover:text-black";

                        teksJawaban.textContent = `${kode}. ${teks}`;

                        label.appendChild(wrapper);
                        label.appendChild(teksJawaban);

                        optionjawaban.appendChild(label);
                    }
                }

                if (buttonsebelum) {
                    const isAwalUjian = index === 0 && currentSectionIndex === 0;
                    buttonsebelum.disabled = isAwalUjian;
                    buttonsebelum.style.opacity =
                        isAwalUjian ? "0.5" : "1";
                }
 

                // penyimpan index berdasarkan soal terakhir
                const isLastSoal = index === BankSoal.length - 1;
                const isLastSection =currentSectionIndex === sectionsData.length -1;
                const sudahDiakhiriUjian = isLastSoal && isLastSection;
            
                //pengkondisian  agar button ujian memilki 2 kondisi agar disabled dan unable di kondisi tertentu
                if(btnDoneUjian){
                    if(sudahDiakhiriUjian){
                        // false berarti disabled nya hilang dan bisa di klik karna kondisi ujian sudah di akhiri
                        btnDoneUjian.disabled = false;
                        btnDoneUjian.classList.remove("opacity-50", "cursor-not-allowed");
                        btnDoneUjian.classList.add("cursor-pointer");
                    }else{
                        //kondisi sebaliknya bernilai true berarti disabled dan tidak bisa di klik karena kondisi soal belum selesai    
                        btnDoneUjian.disabled = true;
                        btnDoneUjian.classList.add("opacity-50", "cursor-not-allowed");
                        btnDoneUjian.classList.remove("cursor-pointer");
                    }if(buttonselanjutnya){
                        buttonselanjutnya.style.backgroundColor = "#2196F3";
                        buttonselanjutnya.innerHTML = `
                        <span>Soal Berikutnya</span>
                        <svg class="w-4 h-4" fill="none"
                            stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M14 5l7 7m0 0l-7 7m7-7H3">
                            </path>
                        </svg>
                    `;
                    }
                    buttonselanjutnya.classList.toggle("opacity-50", sudahDiakhiriUjian);
                    buttonselanjutnya.classList.toggle("cursor-not-allowed", sudahDiakhiriUjian);
                }    

                renderStatusSoal();

                if (Areasoal) {
                    requestAnimationFrame(() => {
                        Areasoal.style.opacity = "1";
                        Areasoal.style.transform = "translateX(0)";
                    });
                }

            }, 150);
        }

        const TidakYakinSementara = {};
        const cbgayakin = document.getElementById('checkTidakYakin');

        cbgayakin?.addEventListener('change', function() {
            const SoalAktif = BankSoal[posisition_soal];

            if (!SoalAktif) return;

            if (this.checked) {
                TidakYakinSementara[SoalAktif.id] = true;
            } else {
                delete TidakYakinSementara[SoalAktif.id];
            }
            simpanKeLocal();
            renderStatusSoal();
        });

        // ==========================================
        // NAVIGASI SOAL
        // ==========================================

        const PopupNextSection = document.getElementById("PopupNextSection");
        const teksPopupNextSection = document.getElementById("teksPopupNextSection");
        const btnBatalNextSection = document.getElementById("btnBatalNextSection");
        const btnYakinNextSection = document.getElementById("btnYakinNextSection");

        let pendingSectionIndex = null;

        function tutupPopupNextSection() {
            pendingSectionIndex = null;
            PopupNextSection?.classList.add("hidden");
            PopupNextSection?.classList.remove("flex");
        }

        btnBatalNextSection?.addEventListener("click", tutupPopupNextSection);
        btnYakinNextSection?.addEventListener("click", function() {
            if (pendingSectionIndex !== null) {
                const targetIndex = pendingSectionIndex;
                tutupPopupNextSection();
                setAktifSection(targetIndex, "kanan");
            }
        });

        buttonsebelum?.addEventListener("click", function() {
            if (posisition_soal > 0) {
                posisition_soal--;
                menampilkansoal(posisition_soal, "kiri");
            } else if (currentSectionIndex > 0) {
                setAktifSection(currentSectionIndex - 1, "kiri", "last");
            }
        });

        //untuk pop up validationb sementara gunakan alert dulu
        btnDoneUjian?.addEventListener("click", function(){
            if(btnDoneUjian.disabled) return;
            modalKonfirmasiValidationsoal();
        })

        buttonselanjutnya?.addEventListener("click", function() {
            if (posisition_soal < BankSoal.length - 1) {
                posisition_soal++;
                menampilkansoal(posisition_soal, "kanan");
            } else if (currentSectionIndex < sectionsData.length - 1) {
                const nextIndex = currentSectionIndex + 1;
                const namaKategoriBerikutnya = sectionsData[nextIndex]?.nama_kategori || "berikutnya";

                pendingSectionIndex = nextIndex;
                if (teksPopupNextSection) {
                    teksPopupNextSection.textContent =
                        `Yakin ingin melanjutkan ke kategori soal ${namaKategoriBerikutnya}?`;
                }
                PopupNextSection?.classList.remove("hidden");
                PopupNextSection?.classList.add("flex");
            } else {
                PopUpExit?.classList.remove("hidden");
                PopUpExit?.classList.add("flex");
            }
        });

        // ==========================================
        // DAFTAR NOMOR SOAL
        // ==========================================

        const gridDaftarSoal =
            document.getElementById("gridDaftarSoal");

        function buatDaftarSoal() {
            if (!gridDaftarSoal) return;

            gridDaftarSoal.innerHTML = "";

            BankSoal.forEach((soal, index) => {
                const button = document.createElement("button");

                button.type = "button";
                button.dataset.index = index;
                button.className =
                    "soal-item w-11 h-11 aspect-square rounded-[8px] text-sm font-bold flex items-center justify-center shadow-xs transition-all cursor-pointer"

                button.textContent = soal.nomor;

                button.addEventListener("click", () => {
                    posisition_soal = index;
                    menampilkansoal(index, "kanan");
                    tutupModalSoal();
                });

                gridDaftarSoal.appendChild(button);
            });

            renderStatusSoal();
        }

        function renderStatusSoal() {
            document.querySelectorAll(".soal-item").forEach((btn) => {
                const index = Number(btn.dataset.index);
                const soal = BankSoal[index];

                if (!soal) return;

                const sudahDijawab = soal.tipe === "essay" ?
                    (JawabanEssaySementara[soal.id] !== undefined && JawabanEssaySementara[soal.id].trim() !== "") :
                    sudahMenjawabPG(JawabanSementara[soal.id]);

                const isaktif = index === posisition_soal;
                const istidakyakin = Boolean(TidakYakinSementara[soal.id]);

                if (istidakyakin) {
                    btn.style.backgroundColor = "#FACC15";
                } else if (sudahDijawab) {
                    btn.style.backgroundColor = "#2563EB";
                } else {
                    btn.style.backgroundColor = "#EF4444";
                }
                if (istidakyakin) {
                    btn.style.color = "#1F2937";
                } else {
                    btn.style.color = "#FFFFFF";
                }


                btn.style.border = isaktif ? "2px solid #2196F3" : "none";
                btn.style.fontWeight = isaktif ? "600" : "500";
                btn.style.boxShadow = isaktif ? "0 4px 10px rgba(33, 150, 243, 0.25)" : "none";
            });

            const elTerjawab = document.getElementById("countTerjawab");
            const elTidakYakin = document.getElementById("countTidakYakin");

            const terjawabKategori = BankSoal.filter(
                (soal) => sudahMenjawabSoal(soal)
            ).length;

            const tidakYakinKategori = BankSoal.filter(
                (soal) => Boolean(TidakYakinSementara[soal.id])
            ).length;

            if (elTerjawab) {
                elTerjawab.textContent = terjawabKategori;
            }

            if (elTidakYakin) {
                elTidakYakin.textContent = tidakYakinKategori;
            }
        }

        // ==========================================
        // MODAL DAFTAR SOAL
        // ==========================================

        const btnKembaliKeSoal =
            document.getElementById("btnKembaliKeSoal");

        const btnDaftarSoal =
            document.getElementById("btnDaftarSoal");

        const btnCloseModal =
            document.getElementById("btnCloseModal");

        const modalDaftarSoal =
            document.getElementById("modalDaftarSoal");

        function tutupModalSoal() {
            modalDaftarSoal?.classList.add("hidden");
            modalDaftarSoal?.classList.remove("flex");
        }

        btnDaftarSoal?.addEventListener("click", () => {
            modalDaftarSoal?.classList.remove("hidden");
            modalDaftarSoal?.classList.add("flex");
        });

        btnKembaliKeSoal?.addEventListener(
            "click",
            tutupModalSoal
        );

        btnCloseModal?.addEventListener(
            "click",
            tutupModalSoal
        );

        modalDaftarSoal?.addEventListener("click", (e) => {
            if (e.target === modalDaftarSoal) {
                tutupModalSoal();
            }
        });

        // timer ujian

        function mulaiTimer() {

            if(timeTertahanTunaNetra) return;
            if (intervalTimer) {
                clearInterval(intervalTimer);
            }
            // waktu target selesai dnegan mengkalulasikan format hari dan waktu saat ini dengan sisa detik
            const WaktuTargetSelesai = Date.now() + (sisaDetik * 1000);
            tampilkanWaktu();

            intervalTimer = setInterval(() => {
                const SelisihMiliDetik = WaktuTargetSelesai - Date.now();
                // sebagai detik dan math floor mengubah desimal menjadi bilangan detik utuh
                sisaDetik = Math.max(0, Math.floor(SelisihMiliDetik / 1000));
                tampilkanWaktu();

                // function mengirim jika waktu 0 atau habis maka jawaban otomatis terkirim
                if (sisaDetik <= 0) {
                    clearInterval(intervalTimer);
                    TampilkanWaktuHabis();
                }
            }, 1000);
        }

        // penyimpan alert waktu 5 menit untuk mencegah muncul pop up berkali kali
        let AlertWaktu5menit = false;

        const PopupWaktu5menit = document.getElementById('PopupWaktu5Menit');
        const CardPopUpwaktu = document.getElementById('CardPopUpwaktu');
        const btnTutupPoupWaktu5menit = document.getElementById('btnTutupPoupWaktu5menit')

        function tutupwaktu5menit(){
            if(!PopupWaktu5menit || !CardPopUpwaktu) return;
            CardPopUpwaktu.classList.remove("scale-100", "opacity-100");
            CardPopUpwaktu.classList.add("scale-95", "opacity-0")
            
            setTimeout(() => {
                PopupWaktu5menit.classList.add("hidden");
                PopupWaktu5menit.classList.remove("flex");
            }, 200);
        }

        btnTutupPoupWaktu5menit?.addEventListener("click", tutupwaktu5menit);


        function Peringatanwaktusisa5mnt(){
            if(AlertWaktu5menit) return;
            AlertWaktu5menit = true;

            // jika user seorang tunanetra maka mengambil function bacakan suara agar pop up nya bisa mengeluarkan suara
            if(typeof ModeTunaNetra !== "undefined" && ModeTunaNetra){
                bacakanSuara("Perhatian Waktu pengerjaan anda tersisa 5 menit manfaatkan waktu anda dengan baik dan benar")
            }

           if(PopupWaktu5menit && CardPopUpwaktu){
            PopupWaktu5menit.classList.remove("hidden");
            PopupWaktu5menit.classList.add("flex");

            requestAnimationFrame(()=> {
                CardPopUpwaktu.classList.remove("scale-95","opacity-0");
                CardPopUpwaktu.classList.add("scale-100","opacity-100");
            })
           }
        }


        function tampilkanWaktu() {
            const jam = Math.floor(sisaDetik / 3600);
            const menit = Math.floor((sisaDetik % 3600) / 60);
            const detik = sisaDetik % 60;   


           if(eljam) eljam.textContent = jam
           if(elmenit) elmenit.textContent = String(menit).padStart(2,"0")
           if(eldetik) eldetik.textContent = String(detik).padStart(2,"0")


           const ElementAngkaTimer = [eljam,elmenit,eldetik];

        //    Menggunakan perulangan agar setiap detik untuk mengubah warna nya jika di bawah detik 300 atau di bawah 5 menit
           if(sisaDetik> 0 && sisaDetik <= 300){
            ElementAngkaTimer.forEach((el) => {
                if (el) el.style.color = "#DC2626";
            });

            Peringatanwaktusisa5mnt();
            // kondisi 3 jika waktu di bawah atau sudah memasuki sepuluh menit
           }else if (sisaDetik> 300 && sisaDetik <=600){
                ElementAngkaTimer.forEach((el) => {
                    if (el)el.style.color = "#D97706";
                });
           }else{
            ElementAngkaTimer.forEach((el) => {
                if(el)el.style.color = "#111827"
            })
           }
           
           TimerValidation();
        }

        // ==========================================
        // KIRIM JAWABAN KE DATABASE
        // ==========================================

        async function kumpulkanJawaban() {
            if (sedangSubmit) return;

            sedangSubmit = true;

            if (intervalTimer) {
                clearInterval(intervalTimer);
            }

            try {
                const response = await fetch(
                    "{{ route('ujian.submit') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": csrfToken
                        },
                        body: JSON.stringify({
                            jawaban: JawabanSementara,
                            jawaban_essay: JawabanEssaySementara
                        })
                    }
                );
                const data = await response.json();

                if (!response.ok || !data.success) {
                    sedangSubmit = false;

                    alert(
                        data.message ||
                        "Jawaban gagal disimpan. Silakan coba lagi."
                    );

                    return;
                }
                localStorage.removeItem(STORAGE_KEY);
                localStorage.removeItem(RAGU_KEY);
                localStorage.removeItem(ESSAY_KEY);

                window.location.href = "{{ route('ujian.hasil') }}";

            } catch (error) {
                console.error("Kesalahan mengirim jawaban:", error);

                sedangSubmit = false;

                alert("Terjadi kesalahan saat mengirim jawaban.");
            }
        }

        // ==========================================
        // POPUP SELESAI UJIAN
        // ==========================================

        const btnTidak =
            document.getElementById('btnTidak');

        const BtnYes =
            document.getElementById('BtnYes');

        BtnYes?.addEventListener("click", function() {
            PopUpExit?.classList.add("hidden");
            PopUpExit?.classList.remove("flex");

            modalKonfirmasiValidationsoal();
        });

        btnTidak?.addEventListener("click", function() {
            PopUpExit?.classList.add("hidden");
            PopUpExit?.classList.remove("flex");
        });

        // ==========================================
        // POPUP PERINGATAN KELUAR
        // ==========================================

        const ConfirmExit =
            document.getElementById("ConfirmExit");

        const btnBatal =
            document.getElementById("btnBatal");

        const Btnsetuju =
            document.getElementById("Btnsetuju");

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

            if (PesanSuara) {
                bunyikansuaraExit(PesanSuara);
            }
        }

        let soundUnlocked = false;

        document.addEventListener("click", function() {
            if (!soundUnlocked && "speechSynthesis" in window) {
                const sound = new SpeechSynthesisUtterance("");

                sound.volume = 0;

                window.speechSynthesis.speak(sound);

                soundUnlocked = true;
            }
        }, {
            once: true
        });

        document.addEventListener("keydown", function(e) {
            if (
                e.key === "Escape" ||
                (e.altKey && e.key.toLowerCase() === "q") ||
                (e.ctrlKey && e.key.toLowerCase() === "q") ||
                (e.altKey && e.key === "F4")
            ) {
                e.preventDefault();

                menunjukanpopupkeluar(
                    "Peringatan! Anda mencoba keluar dari ujian"
                );
            }
        });

        history.pushState(null, null, location.href);

        window.addEventListener("popstate", function() {
            history.pushState(null, null, location.href);

            menunjukanpopupkeluar(
                "Anda tidak diperkenankan kembali masuk ke dalam form ujian jika keluar!"
            );
        });

        btnBatal?.addEventListener("click", function() {
            ConfirmExit?.classList.add("hidden");
            ConfirmExit?.classList.remove("flex");
        });

        Btnsetuju?.addEventListener("click", function() {
            sessionStorage.setItem(
                "Peringatan_cbt",
                "Peserta Telah Keluar Dari Sistem Ujian Ini"
            );

            window.location.href = "{{ route('login') }}";
        });

        const validationselesai = document.getElementById('validationselesai');
        const statSudahDijawab = document.getElementById('statSudahDijawab');
        const statRaguRagu = document.getElementById('statRaguRagu');
        const statBelumDijawab = document.getElementById('statBelumDijawab');
        const boxPeringatanSelesai = document.getElementById('boxPeringatanSelesai');
        const teksPeringatanSelesai = document.getElementById('teksPeringatanSelesai');
        const btnPeriksaLagi = document.getElementById('btnPeriksaLagi');
        const btnYaKumpulkan = document.getElementById('btnYaKumpulkan');

        function modalKonfirmasiValidationsoal() {
            const semuaSoal = sectionsData.flatMap((sec) =>
                (sec.soals || []).map((soal) => ({
                    ...soal,
                    tipe: sec.tipe || soal.tipe || "pg"
                }))
            );
            const totalSoal = semuaSoal.length;

            const jumlahDijawab = semuaSoal.filter(
                (soal) => sudahMenjawabSoal(soal) && !TidakYakinSementara[soal.id]
            ).length;

            const jumlahRagu = semuaSoal.filter(
                (soal) => Boolean(TidakYakinSementara[soal.id])
            ).length;

            const JumahKosong = Math.max(0, totalSoal - jumlahDijawab - jumlahRagu);

            if (statSudahDijawab) statSudahDijawab.textContent = `${jumlahDijawab} soal`;
            if (statRaguRagu) statRaguRagu.textContent = `${jumlahRagu} soal`;
            if (statBelumDijawab) statBelumDijawab.textContent = `${JumahKosong} soal`;

            if (JumahKosong > 0 || jumlahRagu > 0) {
                boxPeringatanSelesai?.classList.remove("hidden");
                boxPeringatanSelesai?.classList.add("flex");
                btnYaKumpulkan?.classList.add("hidden");
                if (teksPeringatanSelesai) {
                    teksPeringatanSelesai.textContent =
                        `Masih ada ${JumahKosong} soal kosong dan ${jumlahRagu} soal ragu-ragu. Yakin ingin mengumpulkan ujian?`;
                }
            } else {
                boxPeringatanSelesai.classList.add("hidden");
                boxPeringatanSelesai.classList.remove("flex");
                btnYaKumpulkan?.classList.remove("hidden");
            }

            validationselesai?.classList.remove("hidden");
            validationselesai?.classList.add("flex");

            TimerValidation();
        }

        const TimerValidationSelesai = document.getElementById("TimerValidationSelesai")
        
        function TimerValidation(){
            // untuk jaga jaga agar ketika elemrnt tidak di temukan maka langsung menghentikan funsi ini
            if(!TimerValidationSelesai) return;
            //membagi jumlah detik dalam satu jam
            const jam = Math.floor(sisaDetik / 3600)
            const menit = Math.floor((sisaDetik % 3600) /60);
            const detik = sisaDetik % 60;

            const textwaktu = jam > 0
            ? `${jam} JAM ${String(menit).padStart(2, "0")} Menit ${String(detik).padStart(2, "0")} Detik` : `${String(menit).padStart(2, "0")} Menit ${String(detik).padStart(2, "0")} Detik`;

            TimerValidationSelesai.textContent = textwaktu;

            if(sisaDetik <= 300){
                TimerValidationSelesai.style.color = "#DC2626";
            }else if(sisaDetik <= 600){
                TimerValidationSelesai.style.color = "#D97706";
            }else{
                TimerValidationSelesai.style.color = "#2563EB";
            }
        }

        btnPeriksaLagi?.addEventListener("click", function() {
            validationselesai?.classList.add("hidden");
            validationselesai?.classList.remove("flex");

            let targetSection = -1;
            let targetSoal = -1;

            // search where the answer is null
            for (let i = 0; i < sectionsData.length; i++) {
                const tipeSection = sectionsData[i].tipe || "pg";
                const soals = sectionsData[i].soals || [];
                const idxKosong = soals.findIndex(
                    (soal) => !sudahMenjawabSoal(soal,tipeSection)
                );
                if (idxKosong !== -1) {
                    targetSection = i;
                    targetSoal = idxKosong;
                    break;
                }
            }

            // if theres no one of answer, search the mark not sure
            if (targetSection === -1) {
                for (let i = 0; i < sectionsData.length; i++) {
                    const soals = sectionsData[i].soals || [];
                    const idxRagu = soals.findIndex(
                        (soal) => Boolean(TidakYakinSementara[soal.id])
                    );
                    if (idxRagu !== -1) {
                        targetSection = i;
                        targetSoal = idxRagu;
                        break;
                    }
                }
            }

            // automatic change to kategori and question number
            if (targetSection !== -1 && targetSoal !== -1) {
                setAktifSection(targetSection, "kiri", targetSoal);
            }
        });

        btnYaKumpulkan?.addEventListener("click", function() {
            validationselesai?.classList.add("hidden");
            validationselesai?.classList.remove("flex");
            kumpulkanJawaban();
        });

        // function pop up validation waktu habis jika waktu habis otomatis terkirim

        const PopUpWaktuHabis = document.getElementById('PopUpWaktuHabis');
        const btnSelanjutnyaWaktuHabis = document.getElementById('btnSelanjutnyaWaktuHabis');
        const countdownwaktu = document.getElementById('countdownwaktu');
        // untuk mengecek jika waktu habis sudah di jalankan maka true dan jika di jaolankan lagi maka tidak bisa false
        let SudahTrigerWaktuHabis = false;
        // menyimpan nilai interval 5 detik sebelum ke route hasil
        let intervalRedirectTonilai = null;
        let urlredirect = "{{ route('ujian.hasil') }}"

        function TampilkanWaktuHabis() {
            if (SudahTrigerWaktuHabis) return;
            SudahTrigerWaktuHabis = true;

            document.querySelectorAll('input[name="jawaban_soal"], #inputJawabanEssay, #checkTidakYakin').forEach((el) => {
                el.disabled = true
            });
            if (buttonsebelum) buttonsebelum.disabled = true;
            if (buttonselanjutnya) buttonselanjutnya.disabled = true;

            if (PopUpWaktuHabis) {
                PopUpWaktuHabis.classList.remove("hidden");
                PopUpWaktuHabis.classList.add("flex");
            }

            KirimJawabanTanparedirect();

            let sisadetiksebelumrediurect = 5; //detik hitung mundur sebelum redirect
            if (countdownwaktu) {
                countdownwaktu.textContent = `(${ sisadetiksebelumrediurect }s)`;
            }
            intervalRedirectTonilai = setInterval(() => {
                sisadetiksebelumrediurect--;
                if (countdownwaktu) {
                    countdownwaktu.textContent = `(${Math.max(0, sisadetiksebelumrediurect)}s)`;
                }
                if (sisadetiksebelumrediurect <= 0) { //jika waktu sudah habis atau 0 maka langsung ke halaman nilai
                    clearInterval(intervalRedirectTonilai)
                    window.location.href = urlredirect;
                }
            }, 1000);
        }

        btnSelanjutnyaWaktuHabis.addEventListener("click", () => {
            if (intervalRedirectTonilai) clearInterval(intervalRedirectTonilai)
            window.location.href = urlredirect
        });


        // async atau ansyncrhouns berfungsi ketika ui masih load maka function ini diam diam di balik layar mengirim kan code nya
        async function KirimJawabanTanparedirect() {
            if (sedangSubmit) return;
            sedangSubmit = true;

            try {
                const response = await fetch("{{ route('ujian.submit') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": csrfToken
                    },
                    body: JSON.stringify({
                        jawaban: JawabanSementara,
                        jawaban_essay: JawabanEssaySementara
                    })
                });
                const data = await response.json();

                if (data.redirect) {
                    urlredirect = data.redirect;
                }
            } catch (error) {
                console.error("Gagal Mengirim Jawabana Otomatis sat waktuhabsi:", error);
            }
        }

        // deklari variable khusus untuk peserta tuna netra
        let ModeTunaNetra = false;
        let SuaraIndonesia = null;
        let SuaraArab = null;
        let antreanSuara = []; //paramether penyimpan antrean
        // let STORAGE_KEY = "cbt_lmpq_backup";

        function muatSuaraIndonesia() {
            if (!("speechSynthesis" in window)) return; //untuk mengecek browser mendukung fitur suara atau tidak 
            const DaftarSuara = window.speechSynthesis.getVoices();

            SuaraIndonesia = DaftarSuara.find((v) => v.lang.toLowerCase().includes("id") || v.lang.includes("ID")) || null //mencari dan memaksa browser mencari voice over bawaan menggunakan bahasa indonesia
            SuaraArab = DaftarSuara.find((v) => v.lang.toLowerCase().includes("ar")) || null; //menggunakan dan mencari voice bahasa arab
        }

        if ("speechSynthesis" in window) {
            muatSuaraIndonesia();
            window.speechSynthesis.onvoiceschanged = muatSuaraIndonesia;
        }

        function MengandungHurufArab(teks){
            // pola regex untuk merender soal nya bernilai true bahasa arab atau ada sepenggal bahasa arab potongan surat
            return /[\u0600-\u06FF]/.test(teks);
        }

        // function pemecah segmen agar 2 bahasa 
        function PecahSegmenBahasa(teksLengkap){
            // untuk menghindari teks kosong
            const TeksBersih = String(teksLengkap || "").trim();

            if(!TeksBersih) return[];
            //pramether penyimpan regex bahasa arab beserta tajwid dll
            const PolaSegmenArab = /([\u0600-\u06FF\u0750-\u077F\u08A0-\u08FF\uFB50-\uFDFF\uFE70-\uFEFF]+(?:\s+[\u0600-\u06FF\u0750-\u077F\u08A0-\u08FF\uFB50-\uFDFF\uFE70-\uFEFF]+)*)/g;
            const PotonganMentah = TeksBersih.split(PolaSegmenArab);

            return PotonganMentah
            .filter((bagian) => bagian && bagian.trim() != "")
            .map((bagian) => ({
                teks: bagian.trim(),
                // untuk memfilter soal yang mengandung ke 2 bahasa
                bahasa: MengandungHurufArab(bagian) ? "ar" : "id"
            }));
        }

        function ProsesAntreanSuara(){
            //memanggil paramether pembungkus antrean agar setelah voice satu selesai maka berhenti
            if(antreanSuara.length == 0) return;
            const itemSekarang = antreanSuara.shift();
            const ucapan = new SpeechSynthesisUtterance(itemSekarang.teks);

            // percabangan memfilter bahasa berdarakan id speech synthesis
            if(itemSekarang.bahasa == "ar"){
                ucapan.lang = "ar-SA";
                ucapan.rate = 0.90; 

                if(SuaraArab) ucapan.voice = SuaraArab;
            }else{
                ucapan.lang = "id-ID";
                ucapan.rate = 0.95;
                if(SuaraIndonesia) ucapan.voice = SuaraIndonesia;
            }
            ucapan.pitch = 1.0;
            
            ucapan.onend = () => {
                ProsesAntreanSuara();
            };

            ucapan.onerror = () => {
                ProsesAntreanSuara();
            };
            window.speechSynthesis.speak(ucapan)
        }

        function bacakanSuara(teks, paksa = false) {
            if (!ModeTunaNetra && !paksa) return; //opperator perbandingan agar function berhenti jika peserta bukan pengidap atau masuk dalam kategori tunanetra

            if (!("speechSynthesis" in window) || !teks) return; //pengamanan jika browser tidak mendukung suara atau teks kosong
            // mengosongkan sisa antrean agar tidak tertumpuk
            antreanSuara = [];

            window.speechSynthesis.cancel(); // agar suara sebelumnya tidak menumpuk 
            antreanSuara = PecahSegmenBahasa(teks);
            ProsesAntreanSuara();
        }


        // sebagai paramther untuk memastikan function timer tunanetra hanya di jalan di dalam user yang memiliki tunantera true
        let timeTertahanTunaNetra = false;

        function lepaskanJedaTimerTunanetra(){
            // cek timer tidak tertahan 
            if(!timeTertahanTunaNetra) return;

            timeTertahanTunaNetra = false;
            mulaiTimer();

            fetch("{{ route('ujian.timer.tunanetra') }}", {
                method: "POST",
                headers: {
                    "Content-Type" : "application/json",
                    "Accept" : "application/json",
                    "X-CSRF-TOKEN": csrfToken
                },
                body: JSON.stringify({})
            }).catch((err) => console.error("Gagal menyinkronkan timer khusus tunanetra:", err));
        }

        // function untuk bacakan soal lengkap
        function BacakanSoalLengkap(teksPembuka = "") {
            if (!ModeTunaNetra) return;

            const soal = BankSoal[posisition_soal]; //mengambil posisi soal yang sedang tampil
            if (!soal) return;
            const KategoriSoalAktif = sectionsData[currentSectionIndex]?.nama_kategori || ""; //Mnedeklarasikan variabel Kategorisoalakyif berdarsarkan section kategori yang aktif dan di kerjakan berdasarkan kategori (Pentahish/umum dll)
            const NarasiGambar = soal.deskripsi_gambar ? `Perhatikan, Soal ini di lengkapi dengan gambar beriku keterangan gambar di dalam soal ini: ${soal.deskripsi_gambar}.` : "";

            if (soal.tipe === "essay") {
                const NaskahEssay =
                    `${teksPembuka} Kategori ${KategoriSoalAktif}. Soal Uraian essay no ${soal.nomor}.${soal.pertanyaan}. Silahkan Ketikan jawaban anda di dalam kotak teks yang tersedia, Lalu tekan panah kanan untuk melanjutkan`;
                bacakanSuara(NaskahEssay);
                return;
            }

            const NaskahPg = `${teksPembuka} Kategori ${KategoriSoalAktif}. Soal Nomor ${soal.nomor}.${soal.pertanyaan}.${NarasiGambar}` +
                `Pilihan 1 A: ${soal.option.A}.` +
                `Pilihan 2 B: ${soal.option.B }.` +
                `Pilihan 3 C: ${soal.option.C}.` +
                `Pilihan 4 D: ${soal.option.D}.` +
                `Tekan Angka 1, 2, 3, atau 4 untuk memilih jawaban atau tekan spasi untuk mengulang soal.`;
            bacakanSuara(NaskahPg);   
        }

        document.addEventListener("keydown", function(e) {
            // untuk memastikan jika user tersebut tunanetra atau bukan jika bukan maka tidak di jalankan indikator keyboard nya
            if (!ModeTunaNetra) return;

            // dekalrasi variable ElementAktif untuk memastikan melalu pengkondisian element yang aktif 
            const ElementAktif = document.activeElement;
            if (ElementAktif && (ElementAktif.tagName === "TEXTAREA" || (ElementAktif.tagName === "INPUT" &&
                    ElementAktif.type === "text"))) {
                return;;
            }

            // jika popupkonfirmasi pindah kategori klik 'Enter' untuk menyetujui dan lanjut
            const popupkat = document.getElementById("PopupNextSection");
            if (popupkat && !popupkat.classList.contains("hidden")) {
                if (e.key === "Enter") {
                    e.preventDefault();
                    document.getElementById("btnYakinNextSection")?.click();
                }
                return;
            }
            // penyimpan key keyboard untuk jawaban a-d mengclikc key keyboard 1-4
            const PetaAngkaKeOpsi = {
                "1": "A",
                "2": "B",
                "3": "C",
                "4": "D"
            };
            if (PetaAngkaKeOpsi[e.key]) {
                e.preventDefault();
                const kodeOpsi = PetaAngkaKeOpsi[e.key];
                // function paramether mencari opsi radio button A-d
                const radioTarget = document.querySelector(`input[name="jawaban_soal"][value="${kodeOpsi}"]`);
                if (radioTarget && !radioTarget.disabled) {
                    radioTarget.checked = true;
                    radioTarget.dispatchEvent(new Event(
                    "change")); //memicu event agar suara muncul ketika di click key dan tersimpan
                }
                return;
            }
            // key keyboard spasi untuk mengulang pembacaan soal
            if (e.code === "Space" || e.key === " ") {
                e.preventDefault();
                BacakanSoalLengkap("Mengulang Soal.");
                return;
            }

            // key keyboard panah kanan untuk ke soal selanjutnya
            if (e.key == "ArrowRight") {
                e.preventDefault();
                buttonselanjutnya
            ?.click(); //menjalankan button selanjutnya agar button tersebut terprogra, dan jalan
                return;
            }

            // key keyboard untuk ke soal sebelumnya
            if (e.key == "ArrowLeft") {
                e.preventDefault();
                buttonsebelum?.click();
                return;
            }

            //pengkondisian untuk membatalkan status ragu ragu pada soal khusus peserta yang memilki status tunarungu
            if (e.key.toLowerCase() === "r") {
                e.preventDefault();
                const cbragu = document.getElementById("checkTidakYakin") || document.getElementById(
                    "checkTidakYakin");
                if (cbragu && !cbragu.disabled) {
                    cbragu.checked = !cbragu.checked;
                    cbragu.dispatchEvent(new Event("change"));
                    bacakanSuara(cbragu.checked ? "Soal ditandai ragu ragu." : "tanda ragu-ragu di batalkan.");
                }
            }
        });


        mulaiUjian();
    </script>
</body>

</html>
