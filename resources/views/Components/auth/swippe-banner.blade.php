<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<div
    style="
        background-image:
            linear-gradient(135deg, rgba(27, 104, 45, 0.72) 26%, rgba(30, 118, 36, 0.35) 88%),
            url('{{ asset('asset/images/bg-loginpeserta.jpeg') }}');
        background-size: cover;
        background-position: right bottom;
        background-repeat: no-repeat;
    "
    class="w-full h-full flex flex-col justify-center px-10 md:px-14 text-white select-none relative overflow-hidden"
>

    <div id="bannerTextLogin" class="relative z-10 transition-opacity duration-500 opacity-100 font-['Poppins'] antialiased">
        <h1 class="font-bold text-3xl md:text-[32px] leading-tight tracking-normal drop-shadow">
            Lajnah Pentahsihan <br> Mushaf Al-Qur'an
        </h1>
        <div class="w-28 h-[3px] bg-[#E2BE52] rounded-full mt-4 mb-3"></div>
        <p class="text-sm md:text-base text-white/95 leading-relaxed drop-shadow">
            Sistem Informasi Ujian berbasis Cbt Lajnah <br> Pentahsihan  Mushaf Al-Qur'an
        </p>
    </div>

    <div id="bannerTextLogin2" class="relative z-10 hidden transition-opacity duration-500 opacity-0 w-full h-full flex flex-col justify-start py-12 font-['Poppins']">
        <div class="font-medium text-xl md:text-[26px] tracking-normal text-white mb-6">
            Token: <span id="tokenAktifDisplay">{{ $jadwalAktif?->kode_akses ?? 'Belum ada token yang aktif' }} </span>
        </div>

        <div class="my-auto">
            <h2 class="text-center font-bold text-lg md:text-[32px] tracking-wide uppercase mb-4">
                INSTRUKSI UMUM
            </h2>

          <ol class="list-decimal list-outside pl-5 space-y-2.5 text-xs md:text-sm text-green-50/95 leading-relaxed">
            <li>Ujian <strong>{{ $jadwalAktif?->judul_ujian ?? 'CBT' }}</strong> berlangsung selama <strong>{{ $jadwalAktif?->durasi ?? '-' }} menit</strong> dengan total <strong>{{ $jadwalAktif?->jumlah_soal ?? '-' }} soal</strong>.</li>
            <li>Masukkan token yang aktif sebelum masa berlaku token habis, lalu konfirmasi untuk memulai sesi.</li>
            <li><strong>Dilarang keluar halaman, menutup browser, atau membuka tab lain</strong> selama ujian berjalan.</li>
            <li>Jangan melakukan kecurangan dalam bentuk apa pun; pelanggaran dapat dicatat sistem atau dilaporkan ke pengawas.</li>
            <li>Klik <strong>Submit / Selesai</strong> hanya jika seluruh soal sudah diperiksa.</li>
        </ol>
        </div>

        <div class="h-4"></div>
    </div>

</div>