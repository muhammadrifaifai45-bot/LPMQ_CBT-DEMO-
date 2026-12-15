<section class="w-full max-w-[1140px] mx-auto bg-[#FFFFFF] rounded-[20px] shadow-xl p-6 md:p-10 min-h-[420px] flex flex-col justify-between relative">
    <div class="flex items-center justify-between mb-4">
                
     <span id="badgeTipeSoal" class="px-3 py-1 rounded-[20px] shadow-xl p-6 md:-10 min-h-[420px] flex flex-col justify-between relative">
        Soal Pilihan Ganda        
     </span>

        <button id="btnDaftarSoal" type="button" class="inline-flex items-center gap-2.5 bg-[#2196F3] hover:bg-[#1976D2] active:scale-[0.98] text-white text-xs font-semibold px-4 py-2 rounded-lg shadow-sm transition-all cursor-pointer">
            <span class="tracking-wide uppercase">DAFTAR SOAL</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="4" y="4" width="16" height="16" rx="2"></rect>
                <path stroke-linecap="round" d="M8 9h8M8 12h8M8 15h5"></path>
            </svg>
        </button>
    </div>
                
    <div class="flex-1 px-2 md:px-6">
        <h2 class="text-gray-900 font-semibold text-base md:text-lg mb-3">
            Soal Pengerjaan
        </h2>

        <p id="teksSoal" class="text-gray-800 text-sm md:text-[15px] leading-relaxed mb-8">
            memuat Pertanyaan...
        </p>

        <div id="opsiJwban" class="space-y-3.5">
            @foreach ( ['A' => 'Ayam', 'B' => 'Ayam', 'C' => 'Ayam', 'D' => 'Ayam'] as $kode => $teks)
            <label class="flex items-center gap-3 cursor-pointer select-none w-fit group" >
                <span class="relative flex items-center justify-center w-4 h-4">
                    <input type="radio" name="jawaban_soal" value="{{ $kode }}" class="peer appearance-none w-4 h-4 rounded-full bg-[#D9D9D9] checked:bg-[#1D9BF0] transition-colors cursor-pointer">
                             <svg class="w-2.5 h-2.5 text-white hidden peer-checked:block pointer-events-none absolute" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </span>
                    
                    <span class="text-sm text-gray-800 group-hover:text-black">{{ $teks }}</span>
            </label>  
            @endforeach
        </div>

        <div id="areaJawabanEssay" class="hidden w-full mt-2">
            <div class="flex items-center justify-between mb-2">
                <label for="inputJawabanEssay" class="text-xs md:tex-sm font-semibold text-[#127218]">
                    Jawaban Uraian anda
                </label>
                <span id="statusSimpanEssay" class="text-xs font-medium text-gray-400">
                    Ketik Jawaban untuk Menyimpan Otomatis
                </span>
            </div>
            <textarea id="inputJawabanEssay" cols="30" rows="7" placeholder="Tuliskan Jawaban dengan lengkap disini" class="w-full rounded-2xl border-2 border-gray-200 bg-[#F9FAFB] p-4 text-sm text-gray-800 leading-relaxed focus:border-[#058C14] focus:bg-white focus:outline-none transition-all resize-y "></textarea>
        </div>
    </div>
</section>

<script>
    (function () {
        const STORAGE_KEY = `cbt_jawaban_{{ $peserta->id ?? 'peserta' }}_{{ $jadwal->id ?? $jadwal_id ?? 'jadwal' }}`;
        const RAGU_KEY = `cbt_ragu_{{ $peserta->id ?? 'peserta' }}_{{ $jadwal->id ?? $jadwal_id ?? 'jadwal' }}`;
        const teksSoalEl = document.getElementById('teksSoal');
        const opsijwbanEl = document.getElementById('opsiJwban');
        let isRecovering = false;

        function getKeySoalAktif() {
            return teksSoalEl?.dataset.soalId || teksSoalEl?.textContent.trim();
        }

        function getStorage() {
            return JSON.parse(localStorage.getItem(STORAGE_KEY) || '{}');
        }

        function getRaguStorage() {
            return JSON.parse(localStorage.getItem(RAGU_KEY) || '{}');
        }

        function recoverAnswer() {
            const key = getKeySoalAktif();
            if (!key || key.toLowerCase().startsWith('memuat pertanyaan')) return;

            isRecovering = true;
            const tersimpan = getStorage()[key] || null;
            
            document.querySelectorAll('input[name="jawaban_soal"]').forEach((radio) => {
                const harusChecked =  (radio.value === tersimpan);
                if(radio.checked !== harusChecked){
                    radio.checked = harusChecked;
                    if(harusChecked) {
                        radio.dispatchEvent(new Event('change', {bubbles:true}));
                    }
                }
            });

            const checkTidakYakinEl = document.getElementById('checkTidakYakin');
            if (checkTidakYakinEl) {
                const harusRagu = Boolean(getRaguStorage()[key]);
                if(checkTidakYakinEl.checked !== harusRagu){
                    checkTidakYakinEl.checked = harusRagu;
                    checkTidakYakinEl.dispatchEvent(new Event('change', {bubbles:true}))
                }
            }
            isRecovering = false;   
        }

        // Simpan jawaban saat radio button diklik
        opsijwbanEl?.addEventListener('change', (e) => {
           if (isRecovering || e.target.name !== 'jawaban_soal') return;
            const key = getKeySoalAktif();
            if (!key || key.toLowerCase().startsWith('memuat pertanyaan')) return;

            const data = getStorage();
            data[key] = e.target.value;
            localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
        });

        // save the tidak yakin button even when peserta leave the website
        document.addEventListener('change', (e) => {
            if (isRecovering || e.target.id !== 'checkTidakYakin') return;
            const key = getKeySoalAktif();
            if (!key || key.toLowerCase().startsWith('memuat pertanyaan')) return;

            const dataRagu = getRaguStorage();
            if (e.target.checked) {
                dataRagu[key] = true;
            } else {
                delete dataRagu[key];
            }
            localStorage.setItem(RAGU_KEY, JSON.stringify(dataRagu));
        });

        // Auto recover ketika soal berganti
        const observer = new MutationObserver(() => recoverAnswer());
        if (teksSoalEl) observer.observe(teksSoalEl, { childList: true, subtree: true, characterData: true, attributes: true });
        if (opsijwbanEl) observer.observe(opsijwbanEl, { childList: true });

        document.addEventListener('DOMContentLoaded', recoverAnswer);

        window.ambilJawabanCbt = getStorage;
        window.ambilRaguCbt = getRaguStorage;
        window.hapusJawabanCbt = () => {
            localStorage.removeItem(STORAGE_KEY);
            localStorage.removeItem(RAGU_KEY);
        };
    })();
</script>