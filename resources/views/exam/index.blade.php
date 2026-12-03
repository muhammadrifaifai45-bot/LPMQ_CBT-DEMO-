<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Pengerjaan Ujian CBT - Lajnah Pentashihan Mushaf Al-Qur'an</title>
    <link rel="icon" type="image/png" href="{{ asset('asset/images/kemenag_logo.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="X-UA-Compatible" content="ie=edge" />
        <title>
            Pengerjaan Ujian Cbt -Latjnah Pentashihan Mushaf Al-Q'uran
        </title>
        <link rel="stylesheet" href="">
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
        <x-exam.daftarsoal />
        <x-exam.confirm-exit />
        <x-exam.footer />
    </div>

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

        const SoalDummy = {
            active: 23,
            terjawab: [10, 11, 14, 19, 22, 28, 30, 34, 37, 39, 41, 42, 43],
            tidakYakin: [6, 7, 15],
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

            renderStatusSoal();

        // Popup & suara confirm exit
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
            bunyikansuaraExit(PesanSuara);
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
            bunyikansuaraExit("Peserta telah keluar dari sistem ujian!");
            setTimeout(() => {
                window.location.href = "{{ route('login') }}";
            }, 2200);
        });
    </script>
</body>
</html>