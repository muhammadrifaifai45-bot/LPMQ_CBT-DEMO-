<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Pengerjaan Ujian Cbt -Latjnah Pentashihan Mushaf Al-Q'uran</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body style="font-family: 'Poppins', sans-serif;" class="min-h-screen w-full relative flex flex-col justify-between py-6 px-4 overflow-x-hidden">

    <div id="bggedung" data-bg="{{ asset('asset/images/lpmqbuilding.jpeg') }}" class="fixed inset-0 bg-cover bg-center z-0"></div>

    <div class="fixed inset-0 z-0 opacity-85" style="background: linear-gradient(135deg, #127218 10%, #A1F2A6 100%)"></div>

    <div class="relative z-10 w-full flex-1 flex flex-col justify-between">
        <x-exam.headerbar/>
        <x-exam.kartupertanyaan/>
        <x-exam.daftarsoal/>
        <x-exam.footer/>
    </div>

    <script>
        const bggedung = document.getElementById('bggedung');
        bggedung.style.backgroundImage=  `url('${bggedung.dataset.bg}')`;

        let sisaDetik = 5 * 60
        const eljam = document.getElementById('timerJam');
        const elmenit = document.getElementById('timerMenit');
        const eldetik = document.getElementById('timerDetik');

        const intervalTimer = setInterval(()=> {
            const jam = Math.floor(sisaDetik / 36000);
            const menit = Math.floor((sisaDetik % 3600) / 60);
            const detik = sisaDetik %60;

            eljam.textContent = jam;
            elmenit.textContent = String(menit).padStart(2,'0');
            eldetik.textContent = String(detik).padStart(2, '0');

            if(sisaDetik <= 0){
                clearInterval(intervalTimer);
                window.location.href = "{{ route('login') }}";
            }
            sisaDetik--;
        }, 1000);

        // Bagian untuk yang Daftar Soal der
        const btnKembaliKeSoal = document.getElementById('btnKembaliKeSoal');
        const btnDaftarSoal = document.getElementById('btnDaftarSoal');
        const btnCloseModal = document.getElementById('btnCloseModal');
        const modalDaftarSoal = document.getElementById('modalDaftarSoal');

       
        function tutupModalSoal(){
            modalDaftarSoal?.classList.add('hidden');
            modalDaftarSoal?.classList.remove('flex');
        }

        btnDaftarSoal.addEventListener('click', ()=>{
            modalDaftarSoal.classList.remove('hidden');
            modalDaftarSoal.classList.add('flex');
        })

        btnKembaliKeSoal.addEventListener('click', () => {
           tutupModalSoal();
        });

        btnCloseModal.addEventListener('click', () => {
           tutupModalSoal();
        });

        modalDaftarSoal.addEventListener('click', (e) => {
            if (e.target === modalDaftarSoal) {
                tutupModalSoal();
            }
        });

        const SoalDummy = {
            active: 23,
            terjawab: [10,11,14,19,22,28,30,34,37,39,41,42,43],
            tidakYakin: [6,7,15]
        }

      function renderStatusSoal() {
            document.querySelectorAll('.soal-item').forEach((btn) => {
                const num = Number(btn.dataset.soal);
                btn.className = 'soal-item h-8 rounded-[6px] text-xs font-medium flex items-center justify-center transition-all cursor-pointer select-none';

                if (num === SoalDummy.active) {
                    btn.style.backgroundColor = '#FFFFFF';
                    btn.style.color = '#2196F3';
                    btn.style.border = '2px solid #2196F3';
                    btn.style.fontWeight = '600';
                    btn.style.boxShadow = '0 4px 10px rgba(33, 150, 243, 0.25)';
                } else if (SoalDummy.tidakYakin.includes(num)) {
                    btn.style.backgroundColor = '#EBCB3E';
                    btn.style.color = '#111827';
                    btn.style.border = 'none';
                    btn.style.fontWeight = '500';
                    btn.style.boxShadow = 'none';
                } else if (SoalDummy.terjawab.includes(num)) {
                    btn.style.backgroundColor = '#058C14';
                    btn.style.color = '#FFFFFF';
                    btn.style.border = 'none';
                    btn.style.fontWeight = '500';
                    btn.style.boxShadow = 'none';
                } else {
                    btn.style.backgroundColor = '#E9E9E9';
                    btn.style.color = '#1F2937';
                    btn.style.border = 'none';
                    btn.style.fontWeight = '500';
                    btn.style.boxShadow = 'none';
                }
            });

            const elTerjawab = document.getElementById('countTerjawab');
            const elTidakYakin = document.getElementById('countTidakYakin');
            if (elTerjawab) elTerjawab.textContent = SoalDummy.terjawab.length;
            if (elTidakYakin) elTidakYakin.textContent = SoalDummy.tidakYakin.length;
        }

        renderStatusSoal();


    </script>
    
</body>
</html>