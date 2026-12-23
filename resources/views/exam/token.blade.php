<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi Token - Lajnah Pentahsihan Al-Qur'an</title>
    <link rel="icon" type="image/png" href="{{ asset('asset/images/kemenag.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="font-family: 'Poppins', sans-serif" class="min-h-screen w-full relative flex items-center justify-center p-4 overflow-x-hidden">

    {{-- Background sama seperti login.blade.php --}}
    <div class="fixed inset-0 bg-cover bg-center" style="background-image: url({{ asset('asset/images/lpmqbuilding.jpeg') }});"></div>
    <div class="fixed inset-0 opacity-85" style="background: linear-gradient(135deg, #127218 10%, #A1F2A6 100%);"></div>

    <main class="relative z-10 w-full max-w-[920px] bg-[#FBF9F9] rounded-[30px] shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">
        {{-- Kiri: Form Token --}}
        <div class="p-8 md:p-10 flex flex-col justify-center">
            <div class="flex items-start gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200 text-[#127218] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l7 4v5c0 5-3.5 8.5-7 9-3.5-.5-7-4-7-9V7l7-4z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.5 12l1.7 1.7L14.8 10" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-gray-900">Verifikasi Token Ujian</h1>
                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                        Masukkan token yang telah diberikan oleh pengawas ujian untuk melanjutkan ke halaman ujian.
                    </p>
                </div>
            </div>

            <div id="alert-box" class="hidden mb-4 p-3 rounded-xl text-xs"></div>

            <form id="form-token" class="space-y-4">
                @csrf
                <div>
                    <label for="konfirmasi_token" class="block text-xs font-semibold text-gray-700 mb-1.5">
                        Token Ujian
                    </label>
                    <input
                        type="text"
                        id="konfirmasi_token"
                        name="konfirmasi_token"
                        placeholder="Contoh: ABC123"
                        required
                        autocomplete="off"
                        class="w-full rounded-xl border border-gray-200 bg-gray-100 px-4 py-2.5 text-sm text-gray-800 uppercase tracking-widest placeholder:normal-case placeholder:tracking-normal focus:bg-white focus:border-[#127218] focus:outline-none focus:ring-2 focus:ring-[#127218]/20"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-[#127218] hover:bg-[#0e5a13] text-white text-sm font-semibold py-2.5 px-4 transition"
                >
                    Masuk ke Ujian
                </button>
            </form>
        </div>

        {{-- Kanan: Panel Hijau LPMQ (tanpa token aktif) --}}
        <div class="relative p-8 md:p-10 text-white flex flex-col justify-between overflow-hidden" style="background: linear-gradient(135deg, #127218 15%, #1e8f27 100%);">
            <div class="absolute inset-0 bg-cover bg-center opacity-20 pointer-events-none" style="background-image: url({{ asset('asset/images/lpmqbuilding.jpeg') }});"></div>

            <div class="relative z-10 space-y-2">
                <span class="inline-block px-3 py-1 rounded-full bg-white/15 text-[11px] font-semibold uppercase tracking-wider">
                    Verifikasi Pengawas
                </span>
                <h2 class="text-xl font-bold leading-snug pt-1">
                    {{ $jadwalAktif?->judul_ujian ?? 'Ujian Berbasis Komputer' }}
                </h2>
                @if ($jadwalAktif?->kode_akses_expired_at)
                    <p class="text-xs text-emerald-100">
                        Berlaku sampai: {{ $jadwalAktif->kode_akses_expired_at->format('d M Y H:i') }} WIB
                    </p>
                @endif
            </div>

            <div class="relative z-10 mt-8 pt-4 border-t border-white/20">
                <p class="text-sm font-semibold">Lajnah Pentashihan Mushaf Al-Qur'an</p>
                <p class="text-xs text-emerald-100/90 mt-1 leading-relaxed">
                    Token akan diberikan oleh proktor. Pastikan koneksi stabil, konfirmasi mulai ujian akan muncul sebelum timer berjalan.
                </p>
            </div>
        </div>
    </main>

    <x-auth.confirm-yakinatautidak />

    <script>
        const formToken = document.getElementById('form-token');
        const alertBox = document.getElementById('alert-box');
        const popupKonfirmasi = document.getElementById('PopUpSetujuAtauTidak');
        const btnMulai = document.getElementById('BtnMulaiConfirm') || document.getElementById('btnMulaiMengerjakan');
        const btnKembali = document.getElementById('BtnKembaliConfirm');

        let pendingFormData = null;

        function showAlert(msg, isError = true) {
            alertBox.textContent = msg;
            alertBox.className = `mb-4 p-3 rounded-xl text-xs ${
                isError ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-emerald-50 text-emerald-700'
            }`;
            alertBox.classList.remove('hidden');
        }

        formToken?.addEventListener('submit', (e) => {
            e.preventDefault();
            alertBox.classList.add('hidden');
            pendingFormData = new FormData(formToken);

            if (popupKonfirmasi) {
                popupKonfirmasi.classList.remove('hidden');
                popupKonfirmasi.classList.add('flex');
            } else {
                submitToken(pendingFormData);
            }
        });

        btnKembali?.addEventListener('click', () => {
            popupKonfirmasi?.classList.add('hidden');
            popupKonfirmasi?.classList.remove('flex');
        });

        async function submitToken(fd) {
            const res = await fetch("{{ route('ujian.token.verify') }}", {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: fd,
            });

            const data = await res.json().catch(() => ({}));
            if (!res.ok || !data.success) {
                showAlert(data.message || 'Token tidak valid atau sudah kedaluwarsa.');
                return;
            }

            window.location.href = data.redirect;
        }

        btnMulai?.addEventListener('click', () => {
            popupKonfirmasi?.classList.add('hidden');
            popupKonfirmasi?.classList.remove('flex');
            if (pendingFormData) submitToken(pendingFormData);
        });
    </script>
</body>
</html>