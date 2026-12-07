<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Ujian Telah selesai -Lajnah Pentahsihan Mushaf AL-Q'uran</title>
    <link rel="icon" type="png" href="{{ asset('asset/images/kemenag_logo.png') }}"/>
    <link rel="stylesheet" href="https://googleapis.com">
    <link rel="stylesheet" href="https://gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">


    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body style="font-family: 'Poppins', sans-serif;" class="min-h-screen w-full relative flex items-center justify-center p-4 overflow-x-hidden">
    <div class="fixed inset-0 bg-cover bg-center z-0" style="background-image: url({{ asset('asset/images/lpmqbuilding.jpeg') }});"></div>

    <div class="fixed inset-0 z-0 opacity-85" style="background: linear-gradient(135deg, #127218 10%, #A1F2A6 100%)"></div>

    <main style="box-shadow: 0px 4px 25px rgba(0, 0, 0, 0.2)" class="relative z-10 w-full max-w-[550px] min-h-[400px] bg-[#FFFFFF] rounded-[30px] px-8 py-12 md:px-14 md:py-16 flex flex-col items-center justify-center text-center">

    <h1 class="font-bold text-4xl md:text-[40px] text-[#058C14] leading-tight mb-6">
        Success !!
    </h1>

    <p class="font-medium text-lg md:text-[15px] text-[#000000] leading-relaxed mb-12">
        Terimakasih Sudah Mengerjakan Ujian <br class="hidden sm:block"> Berbasis CBT, Semoga lolos
    </p>


    <a href="{{ route('login') }}" class="w-full max-w-[500px] py-3.5 px-8 bg-[#058C14] hover:bg-[#047310] active:scale-[0.99] text-[#ffffff] font-semibold text-lg md:text-[24px] rounded-xl shadow-md transition-all inline-flex items-center justify-center cursor-pointer">
        Kembali Ke beranda
    </a>
    </main>


    
</body>
</html>