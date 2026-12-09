<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Hasil Ujian -Lajnah Pentashihan Mushaf Al-Quran</title>
    <link rel="icon" type="pnf" href="{{asset('asset/images/kemenag_logo.png')}}">
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link rel="preconnect" href="https://googleapis.com" rel="stylesheet">

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>
<body style="font-family: 'Poppins', sans-serif;" class="min-h-screen w-full relative flex items-center justify-center p-4 overflow-x-hidden">
    <div class="fixed inset-0 bg-cover bg-center z-0" style="background-image: url({{ asset('asset/images/lpmqbuilding.jpeg') }});"></div>
    <div class="fixed inset-0 z-0 opacity-85" style="background:linear-gradient(135deg, #127218 10%, #A1F2A6 100%)"></div>

    <main style="box-shadow: 0px 8px 30px rgba(0, 0, 0, 0.22)" class="relative z-10 w-full max-w-[540px] bg-[#ffffff] rounded-[24px] px-6 py-8 md:px-10 md:py-9 flex flex-col items-center text-center">
        <div class="w-16 h-16 rounded-full bg-[#058C14] flex items-center justify-center shadow-md mb-4">
            <svg class="w-9 h-9 text-white stroke-[3]" fill="none" stroke="currentColor" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <h1 class="font-bold text-2xl md:text-[30px] text-[#058C14] leading-tight mb-1">
            Ujian Selesai !!
        </h1>

        <p class="font-medium text-xs md:text-sm text-gray-600 mb-5">
            Terimakasih Telah Mengerjakan Ujian
        </p>

        <div class="w-full bg-[#058C14]/10 border border-[#058C14]/20 rounded-2xl py-4 px-6 mb-6">
        <span class="block font-bold text-xs md:text-sm text-[#058C14] uppercase tracking-wider mb-1">
            Nilai Anda
        </span>
        <span class="block font-bold text-5xl md:text-[56px] text-[#058C14] leading-none">
            {{ $hasil->nilai ?? 85 }}
        </span>
        </div>
        
        <div class="w-full flex items-center  gap-2 mb-2.5 text-left">
            <svg class="w-4 h-4 text-[#058C14]" fill="currentColor" viewBox="0 0 20 20">
                <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zm6-4a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zm6-3a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
            </svg>
            <h2 class="font-bold text-sm md:text-base text-gray-800">Rincian Data</h2>
        </div>

        <div class="w-full bg-[#F9FAFB] border border-gray-200/80 rounded-2xl p-4 mb-7 text-left">
            <div class="grid grid-cols-[135px_12px_1fr] md:grid-cols-[155px_16px_1fr] gap-y-2 text-xs md:text-[13px]">
                <span class="font-medium text-gray-500">Nama Peserta</span>
                <span class="text-gray-400">:</span>
                <span class="font-semibold text-gray-800 truncate">{{ $hasil->peserta->nama ?? 'peserta Ujian lpmq' }}</span>

                <span class="font-medium text-gray-500">NIK</span>
                <span class="text-gray-400">:</span>
                <span class="font-semibold text-gray-800">{{ $hasil->peserta->NIK ?? '-'}}</span>

                <span class="font-medium text-gray-500">Jawaban Benar</span>
                <span class="text-gray-400">:</span>
                <span class="font-semibold text-[#058C14]">{{ $hasil->jumlah_benar ?? 0 }}</span>
                <span class="font-medium text-gray-500">Jawaban Salah</span>
                <span class="text-gray-400">:</span>
                <span class="font-semibold text-[#058C14]">{{ $hasil->jumlah_salah ?? 0 }}</span>

                <span class="font-medium text-gray-500">Status Seleksi</span>
                <span class="text-gray-400">:</span>
                <span class="font-bold {{ ($hasil->status_seleksi ?? 'Lulus') === 'Lulus' ? 'text-[#058C14]' : 'text-red-600' }}">
                    {{ $hasil->status_seleksi ?? 'Lulus' }}
                </span>
            </div>
        </div>
        <a href="{{ route('login') }}" class="w-full py-3.5 px-6 bg-[#058C14] hover:bg-[#047310] active:scale-[0.98] text-[#fffff] font-bold text-sm md:text-base rounded-xl shadow-md transition-all inline-flex items-center justify-center gap-2 cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewbox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span class="text-white">kembali</span>
        </a>
    </main> 
    
</body>
</html>