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

        const btnDaftarSoal = document.getElementById('btnDaftarSoal');
        const btnCloseModal = document.getElementById('btnCloseModal');
        const modalDaftarSoal = document.getElementById('modalDaftarSoal');

        btnDaftarSoal.addEventListener('click', ()=>{
            modalDaftarSoal.classList.remove('hidden');
            modalDaftarSoal.classList.add('flex');
        })

        btnCloseModal.addEventListener('click', () => {
            modalDaftarSoal.classList.add('hidden');
            modalDaftarSoal.classList.remove('flex');
        });

        modalDaftarSoal.addEventListener('click', (e) => {
            if (e.target === modalDaftarSoal) {
                modalDaftarSoal.classList.add('hidden');
                modalDaftarSoal.classList.remove('flex');
            }
        });

    </script>
    
</body>
</html>