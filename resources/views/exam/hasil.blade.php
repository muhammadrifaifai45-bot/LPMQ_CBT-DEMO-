
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Ujian - LPMQ CBT</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }

        .confetti {
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 2px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-6px) rotate(20deg); }
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-3 md:p-4"
      style="background: linear-gradient(135deg, #a7b0aa, #7d8980);">
      <div class="fixed inset-0 bg-cover bg-center z-0" style="background-image: url({{ asset('asset/images/lpmqbuilding.jpeg') }});"></div>
      <div class="fixed inset-0 z-0 opacity-85" style="background:linear-gradient(135deg, #127218 10%, #A1F2A6 100%)"></div>



    @php
        $waktuMulai = $hasil->waktu_mulai
            ? \Carbon\Carbon::parse($hasil->waktu_mulai)
            : null;

        $waktuSelesai = $hasil->waktu_selesai
            ? \Carbon\Carbon::parse($hasil->waktu_selesai)
            : null;

        $lamaPengerjaan = ($waktuMulai && $waktuSelesai)
            ? gmdate('H:i:s', max(0, $waktuSelesai->timestamp - $waktuMulai->timestamp))
            : '-';

        $jumlahSoal = $hasil->JadwalUjian->jumlah_soal
            ?? (($hasil->jumlah_benar ?? 0) + ($hasil->jumlah_salah ?? 0));
    @endphp

    <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl overflow-hidden">

        <!-- Dekorasi -->
        <div class="absolute -top-16 -left-16 w-32 h-32 bg-green-100 rounded-full opacity-70"></div>
        <div class="absolute -top-16 -right-16 w-32 h-32 bg-green-100 rounded-full opacity-70"></div>
        <div class="absolute -bottom-20 -left-16 w-36 h-36 bg-green-100 rounded-full opacity-70"></div>
        <div class="absolute -bottom-20 -right-16 w-36 h-36 bg-green-100 rounded-full opacity-70"></div>

        <!-- Confetti -->
        <div class="confetti bg-yellow-400 top-8 left-[25%]"></div>
        <div class="confetti bg-blue-500 top-12 left-[15%]"></div>
        <div class="confetti bg-green-500 top-8 right-[25%]"></div>
        <div class="confetti bg-yellow-400 top-14 right-[15%]"></div>

        <div class="relative z-10 px-5 py-5 md:px-9 md:py-6">

            <!-- Ikon Centang -->
            <div class="flex justify-center mb-2">
                <div class="w-16 h-16 rounded-full bg-green-600 flex items-center justify-center shadow-md shadow-green-200">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-10 h-10 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="3.5">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>

            <!-- Judul -->
            <div class="text-center mb-4">
                <h1 class="text-2xl md:text-3xl font-extrabold text-green-900">
                    Ujian Selesai!
                </h1>

                <p class="text-gray-600 text-sm mt-1">
                    Jawaban Anda telah dikumpulkan.
                </p>
            </div>

            <!-- Nilai -->
            <div class="bg-green-100 rounded-xl px-5 py-3 text-center mb-5">
                <p class="text-green-800 text-sm font-semibold">
                    Nilai Anda
                </p>

                <p class="text-5xl font-extrabold text-green-800 mt-0.5">
                    {{ $hasil->nilai ?? 0 }}
                </p>
            </div>

            <!-- Rincian Data -->   
            <div class="mb-5">

                <div class="flex items-center gap-2 mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5 text-green-700"
                         fill="currentColor"
                         viewBox="0 0 24 24">
                        <path d="M3 13h5v8H3zm7-6h5v14h-5zm7-5h5v19h-5z"/>
                    </svg>

                    <h2 class="text-base font-bold text-green-900">
                        Rincian Data
                    </h2>
                </div>

                <div class="border border-gray-200 rounded-xl overflow-hidden text-sm">

                    <div class="grid grid-cols-[1fr_auto_1.5fr] gap-2 px-3 py-2 border-b border-gray-100">
                        <span class="text-gray-600">Nama Peserta</span>
                        <span class="text-gray-500">:</span>
                        <span class="font-medium text-gray-800 break-words">
                            {{ $hasil->peserta->nama ?? '-' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-[1fr_auto_1.5fr] gap-2 px-3 py-2 bg-green-50 border-b border-gray-100">
                        <span class="text-gray-600">NIP</span>
                        <span class="text-gray-500">:</span>
                        <span class="font-medium text-gray-800 break-words">
                            {{ $hasil->peserta->NIP ?? '-' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-[1fr_auto_1.5fr] gap-2 px-3 py-2 border-b border-gray-100">
                        <span class="text-gray-600">Jumlah Soal</span>
                        <span class="text-gray-500">:</span>
                        <span class="font-medium text-gray-800">
                            {{ $jumlahSoal }} Soal
                        </span>
                    </div>

                    <div class="grid grid-cols-[1fr_auto_1.5fr] gap-2 px-3 py-2 border-b border-gray-100">
                        <span class="text-gray-600">Jumlah Soal PG benar</span>
                        <span class="text-gray-500">:</span>
                        <span class="font-medium text-gray-800">
                            {{ $hasil->jumlah_benar ?? 0 }} Soal
                        </span>
                    </div>
                    <div class="grid grid-cols-[1fr_auto_1.5fr] gap-2 px-3 py-2 border-b border-gray-100">
                        <span class="text-gray-600">Jumlah Soal PG Salah</span>
                        <span class="text-gray-500">:</span>
                        <span class="font-medium text-gray-800">
                            {{ $hasil->jumlah_salah  ?? 0}} Soal
                        </span>
                    </div>


                    <div class="grid grid-cols-[1fr_auto_1.5fr] gap-2 px-3 py-2 bg-green-50 border-b border-gray-100">
                        <span class="text-gray-600">Waktu Mulai</span>
                        <span class="text-gray-500">:</span>
                        <span class="font-medium text-gray-800">
                            {{ $waktuMulai ? $waktuMulai->format('d-m-Y H:i:s') : '-' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-[1fr_auto_1.5fr] gap-2 px-3 py-2 border-b border-gray-100">
                        <span class="text-gray-600">Waktu Selesai</span>
                        <span class="text-gray-500">:</span>
                        <span class="font-medium text-gray-800">
                            {{ $waktuSelesai ? $waktuSelesai->format('d-m-Y H:i:s') : '-' }}
                        </span>
                    </div>

                    <div class="grid grid-cols-[1fr_auto_1.5fr] gap-2 px-3 py-2 bg-green-50">
                        <span class="text-gray-600">Lama Pengerjaan</span>
                        <span class="text-gray-500">:</span>
                        <span class="font-bold text-green-800">
                            {{ $lamaPengerjaan }}
                        </span>
                    </div>

                </div>
            </div>

            <!-- Tombol Dashboard -->
            <div class="flex justify-center">
                <a href="{{ route('login') }}"
                   class="w-full sm:w-auto min-w-[250px] flex items-center justify-center gap-2 px-6 py-3 rounded-xl border-2 border-green-700 text-green-800 text-sm font-bold hover:bg-green-700 hover:text-white transition duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="currentColor"
                         viewBox="0 0 24 24">
                        <path d="M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z"/>
                    </svg>

                    Kembali ke Dashboard
                </a>
            </div>

        </div>
    </div>

</body>
</html>
