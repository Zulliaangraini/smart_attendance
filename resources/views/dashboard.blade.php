<x-app-layout>
    <!-- Script Face-API & Chart.js via CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/@vladmandic/face-api/dist/face-api.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="min-h-screen w-full flex justify-center items-center bg-cover bg-center bg-no-repeat"
         style="background-image: linear-gradient(rgba(15, 23, 42, 0.75), rgba(15, 23, 42, 0.85)), url('{{ asset('images/logo-tempatpsda.jpeg') }}');">

        <!-- CONTAINER FISIK HP -->
        <div class="w-full max-w-[390px] h-screen sm:h-[844px] bg-slate-50 sm:rounded-[45px] sm:shadow-[0_25px_60px_rgba(0,0,0,0.8)] sm:border-[12px] sm:border-black overflow-hidden relative flex flex-col justify-between">
            
            <!-- PONI SMARTPHONE -->
            <div class="hidden sm:block absolute top-0 left-1/2 transform -translate-x-1/2 w-36 h-6 bg-black rounded-b-2xl z-50"></div>

            <!-- A. HEADER APLIKASI -->
            <div class="bg-gradient-to-b from-blue-700 to-indigo-800 pt-9 pb-5 px-5 rounded-b-[28px] shadow-lg shrink-0 relative z-30">
                <div class="flex justify-between items-center mt-1">
                    <div class="flex items-center space-x-2">
                        <div class="w-6 h-6 bg-white rounded-lg p-0.5 flex items-center justify-center shadow-sm">
                            <img src="{{ asset('images/logo-psda.png') }}" alt="Logo PSDA" class="w-full h-full object-contain">
                        </div>
                        <div>
                            <h2 class="text-base font-black text-white tracking-wide leading-none">PSDA Mobile</h2>
                            <p class="text-[9px] text-blue-200 font-semibold tracking-wider uppercase mt-0.5">Sistem Absensi Wajah</p>
                        </div>
                    </div>
                    
                    <!-- AREA KANAN (AVATAR USER) -->
                    <div class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-slate-100 rounded-full overflow-hidden shadow-sm border border-blue-400/20 select-none">
                            <img src="/dataset/Zullia Angraini.jpeg" alt="ZA" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>

                <!-- Info User -->
                <div class="mt-4 bg-white/10 rounded-xl p-3 border border-white/10 backdrop-blur-md flex items-center justify-between">
                    <div class="text-left">
                        <p class="text-[9px] text-blue-200 uppercase tracking-wider">ADMIN AKTIF</p>
                        <p class="text-xs font-bold text-white truncate max-w-[180px]">Zullia Angraini</p>
                    </div>
                    <span class="text-[9px] font-black bg-emerald-50 text-emerald-600 px-2 py-0.5 rounded-full flex items-center gap-1 shadow-sm tracking-wider">
                        ONLINE
                    </span>
                </div>
            </div>

            <!-- B. KONTEN UTAMA -->
            <div class="p-4 flex-1 overflow-y-auto bg-slate-50/50 relative">

                <!-- Notifikasi Flash Sukses/Gagal Laravel -->
                @if (session('success'))
                    <div class="mb-3 p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-center shadow-sm">
                        <p class="text-xs font-bold text-emerald-700">{{ session('success') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-3 p-3 bg-rose-50 border border-rose-200 rounded-xl text-center shadow-sm">
                        <p class="text-xs font-bold text-rose-700">
                            {{ $errors->first('message') ?? $errors->first() ?? 'Wajah tidak dikenali atau terjadi kesalahan sistem.' }}
                        </p>
                    </div>
                @endif

                <!-- 1. VIEW HOME (KAMERA ABSEN) -->
                <div id="view-home" class="space-y-4">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 text-center">
                        <div class="flex justify-between items-center mb-3 px-1">
                            <span class="text-xs font-bold text-slate-800 tracking-wide">Konfirmasi Hadir</span>
                            <span id="status-loading" class="text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full animate-pulse">
                                Memeriksa Validasi...
                            </span>
                        </div>

                        @php
                            $hari = now()->format('l'); // Mendapatkan hari (Monday, Tuesday, etc)
                        @endphp

                        <!-- TAB PEMILIH MODE ABSEN DENGAN VALIDASI -->
                        <div class="flex gap-2 mb-3 bg-slate-200 p-1 rounded-xl">
                            <button id="tab-apel" 
                                onclick="cekJadwal('Apel', '{{ $hari }}')" 
                                class="flex-1 py-2 text-[11px] font-bold rounded-lg bg-white shadow-sm transition-all text-blue-700">
                                Absen Apel
                            </button>
                            <button id="tab-senam" 
                                onclick="cekJadwal('Senam', '{{ $hari }}')" 
                                class="flex-1 py-2 text-[11px] font-bold rounded-lg transition-all text-slate-500">
                                Absen Senam
                            </button>
                        </div>

                        <div id="camera-container" class="relative mx-auto bg-black rounded-xl overflow-hidden w-full aspect-[3/4] max-w-[280px] shadow-inner border border-slate-200/60">
                            <video id="webcam" autoplay muted playsinline class="w-full h-full object-cover" style="transform: scaleX(-1);"></video>
                            <canvas id="overlay" class="absolute top-0 left-0 w-full h-full pointer-events-none z-20"></canvas>
                            
                            <div id="geo-time-blocker" class="hidden absolute inset-0 bg-slate-950/95 z-40 flex flex-col items-center justify-center p-5 text-center">
                                <div id="blocker-icon-container" class="text-rose-500 mb-3 bg-rose-500/10 p-3 rounded-full"></div>
                                <p id="blocker-message" class="text-xs text-white font-bold leading-relaxed"></p>
                            </div>
                        </div>
                        <p class="text-[10px] text-slate-400 mt-2.5">Posisikan wajah Anda tepat di dalam area kamera</p>
                    </div>

                    <!-- FORM ABSENSI -->
                    <form id="form-absen" action="{{ route('absen.store') }}" method="POST" class="hidden">
                        @csrf
                        <input type="hidden" name="latitude" id="input-lat">
                        <input type="hidden" name="longitude" id="input-lng">
                        <input type="hidden" name="status_apel" id="input-status-apel">
                        <input type="hidden" name="jenis_absen" id="input-jenis-absen">
                        <input type="hidden" name="status_wajah" id="input-status-wajah">
                    </form>
                </div>

                <!-- 2. VIEW RIWAYAT -->
                <div id="view-riwayat" class="hidden space-y-4">
                    <div class="flex justify-between items-center px-1">
                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">LOG KEHADIRAN ANDA</h3>
                        
                        <div class="flex items-center gap-2">
                            <select id="select-bulan" onchange="updateDataBulan()" class="bg-slate-100 text-xs font-semibold text-slate-700 border-none rounded-md px-2 py-1 focus:ring-0 cursor-pointer">
                                <option value="1">Januari</option>
                                <option value="2">Februari</option>
                                <option value="3">Maret</option>
                                <option value="4">April</option>
                                <option value="5">Mei</option>
                                <option value="6">Juni</option>
                                <option value="7">Juli</option>
                                <option value="8" selected>Agustus</option>
                                <option value="9">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                            
                            @if(Auth::check() && Auth::user()->name === 'Zullia Angraini')
                                <a href="{{ route('attendance.rekap') }}" target="_blank" class="inline-flex items-center text-[10px] font-bold bg-emerald-600 text-white px-2.5 py-1 rounded-md shadow-sm hover:bg-emerald-700 transition-colors">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"></path>
                                    </svg>
                                    Cetak
                                </a>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Tombol Filter -->
                    <div class="grid grid-cols-3 gap-1 bg-slate-200/60 p-1 rounded-xl">
                        <button id="btn-chart-mingguan" onclick="toggleChartType('mingguan')" class="bg-white text-slate-800 text-[9px] font-bold py-1.5 rounded-lg shadow-sm transition-all">
                            Mingguan
                        </button>
                        <button id="btn-chart-bulanan" onclick="toggleChartType('bulanan')" class="text-slate-500 hover:text-slate-800 text-[9px] font-medium py-1.5 rounded-lg transition-all">
                            Bulanan
                        </button>
                        <button id="btn-chart-tahunan" onclick="toggleChartType('tahunan')" class="text-slate-500 hover:text-slate-800 text-[9px] font-medium py-1.5 rounded-lg transition-all">
                            Tahunan
                        </button>
                    </div>

                    <!-- Chart -->
                    <div class="bg-white rounded-2xl border border-slate-100 p-3.5 shadow-sm">
                        <div class="relative w-full h-[180px]">
                            <canvas id="chartKehadiran"></canvas>
                        </div>
                    </div>

                    <!-- HARI INI STATUS BOX DINAMIS -->
                    @php
                        $hariIni = now()->toDateString();
                        $apelHariIni = $riwayatApel->where('tanggal', $hariIni)->first();
                        $senamHariIni = $riwayatSenam->where('tanggal', $hariIni)->first();
                    @endphp

                    <div class="space-y-3">
                        @if($apelHariIni)
                            <div class="p-4 bg-blue-50/80 border border-blue-200 rounded-2xl text-center shadow-sm">
                                <p class="text-xs font-black text-blue-800 uppercase tracking-wide">Status Apel Hari Ini</p>
                                <p class="text-[11px] text-blue-700 font-bold mt-0.5">
                                    {{ $apelHariIni->status }}, {{ \Carbon\Carbon::parse($apelHariIni->jam_masuk)->format('H:i') }} WIB
                                </p>
                            </div>
                        @endif

                        @if($senamHariIni)
                            <div class="p-4 bg-emerald-50/80 border border-emerald-200 rounded-2xl text-center shadow-sm">
                                <p class="text-xs font-black text-emerald-800 uppercase tracking-wide">Status Senam Hari Ini</p>
                                <p class="text-[11px] text-emerald-700 font-bold mt-0.5">
                                    {{ $senamHariIni->status }}, {{ \Carbon\Carbon::parse($senamHariIni->jam_masuk)->format('H:i') }} WIB
                                </p>
                            </div>
                        @endif

                        @if(!$apelHariIni && !$senamHariIni)
                            <div class="text-center py-6 bg-white border border-dashed border-slate-200 rounded-2xl">
                                <p class="text-xs font-bold text-slate-700">Belum Ada Riwayat Hari Ini</p>
                            </div>
                        @endif
                    </div>
                </div> <!-- PENUTUP DIV view-riwayat -->
                <!-- 3. VIEW PROFIL -->
                <div id="view-profil" class="hidden space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 text-center shadow-sm">
                        <div class="w-24 h-24 bg-slate-100 mx-auto rounded-full border-2 border-indigo-600 overflow-hidden shadow-inner flex items-center justify-center">
                            <img src="/dataset/Zullia Angraini.jpeg" alt="Foto Profil Zullia Angraini" class="w-full h-full object-cover">
                        </div>
                        <h4 class="text-base font-bold text-slate-800 mt-4">Zullia Angraini</h4>
                        <p class="text-xs text-slate-400 font-medium mt-1">NIP. 000009011282429079</p>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-100 p-4 shadow-sm space-y-3 text-left">
                        <div>
                            <label class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Instansi Pengonfirmasi</label>
                            <p class="text-xs font-semibold text-slate-800 mt-0.5">Dinas PSDA Provinsi Sumatera Selatan</p>
                        </div>
                        <hr class="border-slate-100">
                        <div>
                            <label class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Jabatan / Posisi</label>
                            <p class="text-xs font-semibold text-slate-800 mt-0.5">Sub Bagian Umum dan Kepegawaian Sekretariat</p>
                        </div>
                        <hr class="border-slate-100">
                        <div>
                            <label class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Alamat Surel</label>
                            <p class="text-xs font-semibold text-slate-800 mt-0.5">{{ Auth::user()->email ?? 'zullia@psda.go.id' }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full bg-rose-50 hover:bg-rose-100 border border-rose-200/60 text-rose-600 font-bold py-2.5 rounded-xl text-xs tracking-wide transition-colors flex items-center justify-center gap-1.5 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                            </svg>
                            Keluar dari Aplikasi
                        </button>
                    </form>
                </div>

            </div>

            <!-- C. NAVIGATION BAR -->
            <div class="bg-white border-t border-slate-200/80 px-6 py-2.5 shrink-0 relative z-30 flex justify-around items-center sm:pb-4">
                <button id="nav-home" onclick="switchView('home')" class="flex flex-col items-center gap-1 text-blue-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21.75h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21.75h2.25V17.25h2.25v4.5h2.25" />
                    </svg>
                    <span class="text-[10px] font-bold">Home</span>
                </button>
                <button id="nav-riwayat" onclick="switchView('riwayat')" class="flex flex-col items-center gap-1 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5.586a1 1 0 0 1 .707.293l5.414 5.414a1 1 0 0 1 .293.707V19a2 2 0 0 1-2 2Z" />
                    </svg>
                    <span class="text-[10px] font-medium">Riwayat</span>
                </button>
                <button id="nav-profil" onclick="switchView('profil')" class="flex flex-col items-center gap-1 text-slate-400 hover:text-slate-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    <span class="text-[10px] font-medium">Profil</span>
                </button>
            </div>

        </div>
    </div>

<!-- SCRIPT ENGINE CORE -->
    <script>
        let absensiChart = null;

        // DATA INJECTION DINAMIS DARI LARAVEL BLADE KONTROLLER KE CHART JAVASCRIPT
        const datasetAplikasi = {
            mingguan: {
                labels: ['Mgu 1', 'Mgu 2', 'Mgu 3', 'Mgu 4'],
                hadir: [
                    {{ $riwayatAbsen->where('status', 'Tepat Waktu')->count() + $riwayatAbsen->where('status', 'Ikut Apel')->count() }}, 0, 0, 0
                ],
                terlambat: [
                    {{ $riwayatAbsen->where('status', 'Terlambat')->count() + $riwayatAbsen->where('status', 'Tidak Ikut Apel')->count() + $riwayatAbsen->filter(function($item) { return str_contains(strtolower($item->status), 'terlambat'); })->count() }}, 0, 0, 0
                ],
                alfa: [
                    {{ $riwayatAbsen->where('status', 'Alfa')->count() }}, 0, 0, 0
                ],
                sakit: [
                    {{ $riwayatAbsen->where('status', 'Sakit')->count() }}, 0, 0, 0
                ]
            },
            bulanan: {
                labels: ['Mei', 'Juni', 'Juli', 'Agst', 'Sep', 'Okt', 'Nov', 'Des'],
                hadir: [0, 0, {{ $riwayatAbsen->where('status', 'Tepat Waktu')->count() + $riwayatAbsen->where('status', 'Ikut Apel')->count() }}, 0],
                terlambat: [0, 0, {{ $riwayatAbsen->where('status', 'Terlambat')->count() + $riwayatAbsen->where('status', 'Tidak Ikut Apel')->count() + $riwayatAbsen->filter(function($item) { return str_contains(strtolower($item->status), 'terlambat'); })->count() }}, 0],
                alfa: [0, 0, {{ $riwayatAbsen->where('status', 'Alfa')->count() }}, 0],
                sakit: [0, 0, {{ $riwayatAbsen->where('status', 'Sakit')->count() }}, 0]
            },
            tahunan: {
                labels: ['2024', '2025', '2026', '2027'],
                hadir: [0, 0, {{ $riwayatAbsen->where('status', 'Tepat Waktu')->count() + $riwayatAbsen->where('status', 'Ikut Apel')->count() }}],
                terlambat: [0, 0, {{ $riwayatAbsen->where('status', 'Terlambat')->count() + $riwayatAbsen->where('status', 'Tidak Ikut Apel')->count() + $riwayatAbsen->filter(function($item) { return str_contains(strtolower($item->status), 'terlambat'); })->count() }}],
                alfa: [0, 0, {{ $riwayatAbsen->where('status', 'Alfa')->count() }}],
                sakit: [0, 0, {{ $riwayatAbsen->where('status', 'Sakit')->count() }}]
            }
        };

        function initChart() {
            const ctx = document.getElementById('chartKehadiran').getContext('2d');
            absensiChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: datasetAplikasi.mingguan.labels,
                    datasets: [
                        { label: 'Hadir', data: datasetAplikasi.mingguan.hadir, backgroundColor: '#10b981', borderRadius: 4 },
                        { label: 'Terlambat', data: datasetAplikasi.mingguan.terlambat, backgroundColor: '#f59e0b', borderRadius: 4 },
                        { label: 'Alfa', data: datasetAplikasi.mingguan.alfa, backgroundColor: '#ef4444', borderRadius: 4 },
                        { label: 'Sakit', data: datasetAplikasi.mingguan.sakit, backgroundColor: '#3b82f6', borderRadius: 4 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    devicePixelRatio: 2, // <--- TAMBAHKAN BARIS INI
                    plugins: {
                        legend: { position: 'top', labels: { boxWidth: 8, font: { size: 8, weight: 'bold' } } }
                    },
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1, font: { size: 9 } } },
                        x: { grid: { display: false }, ticks: { font: { size: 9, weight: 'bold' } } }
                    }
                }
            });
        }

        function toggleChartType(type) {
            const btnMingguan = document.getElementById('btn-chart-mingguan');
            const btnBulanan = document.getElementById('btn-chart-bulanan');
            const btnTahunan = document.getElementById('btn-chart-tahunan');

            [btnMingguan, btnBulanan, btnTahunan].forEach(b => {
                b.className = "text-slate-500 hover:text-slate-800 text-[9px] font-medium py-1.5 rounded-lg transition-all";
            });

            if (type === 'mingguan') {
                btnMingguan.className = "bg-white text-slate-800 text-[9px] font-bold py-1.5 rounded-lg shadow-sm transition-all";
                absensiChart.data.labels = datasetAplikasi.mingguan.labels;
                absensiChart.data.datasets[0].data = datasetAplikasi.mingguan.hadir;
                absensiChart.data.datasets[1].data = datasetAplikasi.mingguan.terlambat;
                absensiChart.data.datasets[2].data = datasetAplikasi.mingguan.alfa;
                absensiChart.data.datasets[3].data = datasetAplikasi.mingguan.sakit;
            } else if (type === 'bulanan') {
                btnBulanan.className = "bg-white text-slate-800 text-[9px] font-bold py-1.5 rounded-lg shadow-sm transition-all";
                absensiChart.data.labels = datasetAplikasi.bulanan.labels;
                absensiChart.data.datasets[0].data = datasetAplikasi.bulanan.hadir;
                absensiChart.data.datasets[1].data = datasetAplikasi.bulanan.terlambat;
                absensiChart.data.datasets[2].data = datasetAplikasi.bulanan.alfa;
                absensiChart.data.datasets[3].data = datasetAplikasi.bulanan.sakit;
            } else if (type === 'tahunan') {
                btnTahunan.className = "bg-white text-slate-800 text-[9px] font-bold py-1.5 rounded-lg shadow-sm transition-all";
                absensiChart.data.labels = datasetAplikasi.tahunan.labels;
                absensiChart.data.datasets[0].data = datasetAplikasi.tahunan.hadir;
                absensiChart.data.datasets[1].data = datasetAplikasi.tahunan.terlambat;
                absensiChart.data.datasets[2].data = datasetAplikasi.tahunan.alfa;
                absensiChart.data.datasets[3].data = datasetAplikasi.tahunan.sakit;
            }
            absensiChart.update();
        }

        function switchView(target) {
                const views = ['home', 'riwayat', 'profil'];
                views.forEach(v => {
                    const el = document.getElementById(`view-${v}`);
                    const nav = document.getElementById(`nav-${v}`);
                    if (v === target) {
                        el.classList.remove('hidden');
                        nav.classList.add('text-blue-600', 'font-bold');
                        nav.classList.remove('text-slate-400', 'font-medium');
                    } else {
                        el.classList.add('hidden');
                        nav.classList.remove('text-blue-600', 'font-bold');
                        nav.classList.add('text-slate-400', 'font-medium');
                    }
                });
            }

        function cekJadwal(kegiatan, hariIni) {
                if (kegiatan === 'Apel' && hariIni !== 'Monday') {
                    alert('Maaf, absen Apel hanya tersedia di hari Senin.');
                    return;
                }
                if (kegiatan === 'Senam' && hariIni !== 'Wednesday') {
                    alert('Maaf, absen Senam hanya tersedia di hari Rabu.');
                    return;
                }
                pilihMode(kegiatan.toLowerCase());
            }

        function hitungStatusApel(mode) {
            const sekarang = new Date();
            const hari = sekarang.getDay(); // 1 = Senin, 3 = Rabu
            const jam = sekarang.getHours();
            const menit = sekarang.getMinutes();
            const totalMenit = (jam * 60) + menit;

            // Batas Waktu
            const batasApel = 8 * 60;   // 08:00 = 480 menit
            const batasSenam = 9 * 60;  // 09:00 = 540 menit

            if (mode === 'apel') {
                if (hari !== 1) return "Terlambat: Bukan hari Apel"; // Hanya Senin
                return (totalMenit <= batasApel) ? "Tepat Waktu" : "Terlambat";
            } 
            
            else if (mode === 'senam') {
                if (hari !== 3) return "Terlambat: Bukan hari Senam"; // Hanya Rabu
                return (totalMenit <= batasSenam) ? "Tepat Waktu" : "Terlambat";
            }

            return "Tepat Waktu";
        }

        function pilihMode(mode) {
            // SIMPAN PILIHAN KE MEMORI BROWSER AGAR TIDAK BERUBAH SENDIRI
            localStorage.setItem('active_absen_mode', mode);

            document.getElementById('input-status-apel').value = (mode === 'senam') ? 'Senam' : 'Apel';
            
            let statusAbsen = hitungStatusApel(mode); 
            document.getElementById('input-jenis-absen').value = statusAbsen;

            document.getElementById('tab-apel').className = (mode === 'apel') ? 
                "flex-1 py-2 text-[11px] font-bold rounded-lg bg-white shadow-sm transition-all text-blue-700" : 
                "flex-1 py-2 text-[11px] font-bold rounded-lg transition-all text-slate-500";
            
            document.getElementById('tab-senam').className = (mode === 'senam') ? 
                "flex-1 py-2 text-[11px] font-bold rounded-lg bg-white shadow-sm transition-all text-blue-700" : 
                "flex-1 py-2 text-[11px] font-bold rounded-lg transition-all text-slate-500";
        }

    document.addEventListener("DOMContentLoaded", function() {
        switchView('home');
        initChart(); 

        const modeTerakhir = localStorage.getItem('active_absen_mode');
        if (modeTerakhir) {
            pilihMode(modeTerakhir); // Set tombol sesuai yang terakhir diklik (Apel atau Senam)
        } else {
            pilihMode('apel'); // Default awal jika belum pernah klik apa pun
        }

        const video = document.getElementById('webcam');
        const loadingStatus = document.getElementById('status-loading');
        const blockerElement = document.getElementById('geo-time-blocker');
        const blockerMessage = document.getElementById('blocker-message');
        const blockerIconContainer = document.getElementById('blocker-icon-container');
        
        const btnApel = document.getElementById('btn-absen-apel');
        const btnSenam = document.getElementById('btn-absen-senam');
        const formAbsen = document.getElementById('form-absen');

        let faceMatcher = null;
        let absenTembak = false; 
        let isCameraActive = false;
        let isFaceRecognized = false; 

        const PSDA_LAT = -2.975706;  
        const PSDA_LNG = 104.749197; 
        const MAKS_RADIUS_METER = 50000; 

        const svgIcons = {
            location: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 text-rose-500"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a7.5 7.5 0 1 1 15 0Z" /></svg>`,
            lock: `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8 text-rose-500"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>`
        };

        function hitungJarakMeter(lat1, lon1, lat2, lon2) {
            const R = 6371e3; 
            const phi1 = lat1 * Math.PI / 180;
            const phi2 = lat2 * Math.PI / 180;
            const deltaPhi = (lat2 - lat1) * Math.PI / 180;
            const deltaLambda = (lon2 - lon1) * Math.PI / 180;

            const a = Math.sin(deltaPhi / 2) * Math.sin(deltaPhi / 2) +
                      Math.cos(phi1) * Math.cos(phi2) *
                      Math.sin(deltaLambda / 2) * Math.sin(deltaLambda / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            return R * c; 
        }

        function kunciAplikasi(judul, deskripsi, iconKey) {
            blockerIconContainer.innerHTML = svgIcons[iconKey] || svgIcons.lock;
            blockerIconContainer.className = "mb-3 bg-rose-500/10 p-3 rounded-full";
            
            blockerMessage.innerHTML = `<span class="text-sm font-extrabold text-white tracking-wide uppercase">${judul}</span><br><span class="text-[11px] text-slate-400 mt-2 block font-normal leading-normal">${deskripsi}</span>`;
            blockerElement.classList.remove('hidden');
            loadingStatus.innerText = "Akses Dikunci";
            loadingStatus.className = "text-[10px] font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full";
            
            if (video.srcObject) {
                video.srcObject.getTracks().forEach(track => track.stop());
            }
        }

        function inisialisasiAbsen() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const userLat = position.coords.latitude;
                        const userLng = position.coords.longitude;

                        document.getElementById('input-lat').value = userLat;
                        document.getElementById('input-lng').value = userLng;

                        const jarak = hitungJarakMeter(userLat, userLng, PSDA_LAT, PSDA_LNG);

                        if (jarak > MAKS_RADIUS_METER) {
                            kunciAplikasi("DI LUAR AREA KANTOR", `Anda terdeteksi berada sekitar ${jarak.toFixed(0)} meter di luar area koordinat Dinas PSDA.`, 'location');
                        } else {
                            loadingStatus.innerText = "SIAP ABSEN";
                            loadingStatus.className = "text-[10px] font-bold text-slate-600 bg-slate-100 px-2 py-0.5 rounded-full";
                        }
                    },
                    (error) => {
                        kunciAplikasi("GPS TIDAK TERDETEKSI", "Gagal mengunci lokasi. Pastikan GPS perangkat Anda aktif dan izin lokasi browser telah diberikan.", 'location');
                    },
                    { 
                        enableHighAccuracy: true, 
                        timeout: 10000,
                        maximumAge: 0
                    }
                );
            } else {
                kunciAplikasi("FITUR TIDAK DIDUKUNG", "Browser perangkat Anda tidak mendukung pelacakan Geolocation.", 'lock');
            }
        }

        // Panggil startVideo() otomatis di sini agar kamera langsung aktif sejak halaman dibuka
        startVideo();

        // Fungsi startVideo yang disempurnakan agar tidak hitam
        function startVideo(callback) {
            if (isCameraActive) {
                if (callback) callback();
                return;
            }

            loadingStatus.innerText = "Membuka Kamera...";
            loadingStatus.className = "text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full";

            navigator.mediaDevices.getUserMedia({ 
                video: { width: 640, height: 480 },
                audio: false 
            })
            .then(stream => {
                video.srcObject = stream;
                video.muted = true;
                video.playsInline = true;
                
                // Memastikan video benar-benar di-play agar stream tertampil
                video.play().then(() => {
                    isCameraActive = true;
                    loadingStatus.innerText = "Memuat Model...";
                    loadModels();
                    if (callback) callback();
                }).catch(err => {
                    console.error("Gagal play video:", err);
                });
            })
            .catch(err => {
                console.error("Gagal akses kamera:", err);
                loadingStatus.innerText = "Kamera Terblokir";
                loadingStatus.className = "text-[10px] font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full";
            });
        }

        // Event listener saat tombol Absen Apel ditekan
        if (btnApel) {
            btnApel.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Cek Jeda Waktu 10 Menit
                const keyWaktu = 'Apel';
                const waktuTerakhir = localStorage.getItem(`last_absen_${keyWaktu}`);
                const sekarang = new Date().getTime();
                const batasJedaMs = 10 * 60 * 1000;

                if (waktuTerakhir && (sekarang - parseInt(waktuTerakhir) < batasJedaMs)) {
                    const sisaMenit = Math.ceil((batasJedaMs - (sekarang - parseInt(waktuTerakhir))) / (60 * 1000));
                    alert(`Mohon tunggu ${sisaMenit} menit lagi sebelum melakukan Absen Apel kembali.`);
                    return;
                }

                // HANYA MENGUBAH MODE / TAMPILAN TOMBOL KE APEL
                pilihMode('apel');

                if (!isCameraActive) {
                    alert("Kamera sedang disiapkan, mohon tunggu sebentar.");
                    startVideo();
                } else {
                    // Jangan langsung submit di sini, biarkan user melihat bahwa tombol Apel sedang aktif
                    alert("Mode Absen Apel dipilih. Silakan arahkan wajah ke kamera.");
                }
            });
        }

        // Event listener saat tombol Absen Senam ditekan
        if (btnSenam) {
            btnSenam.addEventListener('click', function(e) {
                e.preventDefault();

                // Cek Jeda Waktu 10 Menit
                const keyWaktu = 'Senam';
                const waktuTerakhir = localStorage.getItem(`last_absen_${keyWaktu}`);
                const sekarang = new Date().getTime();
                const batasJedaMs = 10 * 60 * 1000;

                if (waktuTerakhir && (sekarang - parseInt(waktuTerakhir) < batasJedaMs)) {
                    const sisaMenit = Math.ceil((batasJedaMs - (sekarang - parseInt(waktuTerakhir))) / (60 * 1000));
                    alert(`Mohon tunggu ${sisaMenit} menit lagi sebelum melakukan Absen Senam kembali.`);
                    return;
                }

                // HANYA MENGUBAH MODE / TAMPILAN TOMBOL KE SENAM
                pilihMode('senam');

                if (!isCameraActive) {
                    alert("Kamera sedang disiapkan, mohon tunggu sebentar.");
                    startVideo();
                } else {
                    // Jangan langsung submit di sini, biarkan user melihat bahwa tombol Senam sedang aktif
                    alert("Mode Absen Senam dipilih. Silakan arahkan wajah ke kamera.");
                }
            });
        }

        function loadModels() {
            Promise.all([
                faceapi.nets.ssdMobilenetv1.loadFromUri('/models'),
                faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
                faceapi.nets.faceRecognitionNet.loadFromUri('/models')
            ]).then(() => {
                loadingStatus.innerText = "Verifikasi Database...";
                initFaceMatcher();
            }).catch(err => {
                loadingStatus.innerText = "Gagal AI";
            });
        }

        async function initFaceMatcher() {
            const label = "{{ Auth::user()->name }}"; 
            const extensions = ['jpeg', 'jpg'];
            let img = null;

            try {
                for (let ext of extensions) {
                    try {
                        const fileTarget = `/dataset/${label}.${ext}`;
                        img = await faceapi.fetchImage(fileTarget);
                        break; 
                    } catch (e) {
                        // Lanjut ekstensi berikutnya jika gagal
                    }
                }

                if (!img) {
                    loadingStatus.innerText = "Dataset Kosong / Foto Tidak Ditemukan";
                    loadingStatus.className = "text-[10px] font-bold text-rose-500 bg-rose-50 px-2 py-0.5 rounded-full";
                    return;
                }

                const detections = await faceapi.detectSingleFace(img).withFaceLandmarks().withFaceDescriptor();
                
                if (!detections) {
                    loadingStatus.innerText = "Dataset Buram";
                    return;
                }

                const labeledFaceDescriptors = new faceapi.LabeledFaceDescriptors(label, [detections.descriptor]);
                faceMatcher = new faceapi.FaceMatcher(labeledFaceDescriptors, 0.55);

                loadingStatus.innerText = "SCAN READY";
                loadingStatus.className = "text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full";
            } catch (error) {
                loadingStatus.innerText = "Gagal Memuat Dataset";
                loadingStatus.className = "text-[10px] font-bold text-rose-500 bg-rose-50 px-2 py-0.5 rounded-full";
            }
        }

        // Ambil koordinat GPS otomatis saat halaman dimuat
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((position) => {
                const latInput = document.getElementById('latitude');
                const lonInput = document.getElementById('longitude');
                if (latInput) latInput.value = position.coords.latitude;
                if (lonInput) lonInput.value = position.coords.longitude;
            }, (error) => {
                console.warn("GPS tidak aktif atau izin ditolak:", error);
            });
        }

        video.addEventListener('play', () => {
            const canvas = document.getElementById('overlay');
            if (!canvas) return;
            
            canvas.width = video.clientWidth;
            canvas.height = video.clientHeight;

            const displaySize = { width: video.clientWidth, height: video.clientHeight };
            faceapi.matchDimensions(canvas, displaySize);

            const intervalId = setInterval(async () => {
                if (absenTembak || isFaceRecognized) {
                    const ctx = canvas.getContext('2d');
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    clearInterval(intervalId);
                    return;
                }

                const detections = await faceapi.detectAllFaces(video).withFaceLandmarks().withFaceDescriptors();
                const resizedDetections = faceapi.resizeResults(detections, displaySize);
                
                const ctx = canvas.getContext('2d');
                ctx.clearRect(0, 0, canvas.width, canvas.height);

                if (faceMatcher && resizedDetections.length > 0) {
                    const results = resizedDetections.map(d => faceMatcher.findBestMatch(d.descriptor));
                    
                    results.forEach((result, i) => {
                        const rawBox = resizedDetections[i].detection.box;
                        const size = rawBox.width * 2; 

                        const box = {
                            x: rawBox.x - (rawBox.width * 0.6),
                            y: rawBox.y - (rawBox.height * 0.02), 
                            width: size,
                            height: size 
                        };

                        ctx.strokeStyle = '#4cd64a';
                        ctx.lineWidth = 3;
                        ctx.strokeRect(box.x, box.y, box.width, box.height);

                        ctx.fillStyle = '#6eda6e';
                        ctx.fillRect(box.x, box.y - 27, box.width, 27);
                        ctx.fillStyle = '#ffffff';
                        ctx.font = '14px sans-serif';
                        ctx.fillText(result.toString(), box.x + 6, box.y - 7);
                        
                        const labelStr = result.toString(); 

                        if (labelStr && !labelStr.toLowerCase().includes("unknown")) {
                            let statusKehadiran = "Tepat Waktu";
                            try {
                                const activeMode = document.getElementById('input-status-apel')?.value.toLowerCase().includes('senam') ? 'senam' : 'apel';
                                if (typeof hitungStatusApel === 'function') {
                                    statusKehadiran = hitungStatusApel(activeMode);
                                }
                            } catch (err) {
                                console.log("Menggunakan default status kehadiran");
                            }

                            // Masukkan data ke input form HTML
                            const inputJenisAbsen = document.getElementById('input-jenis-absen');
                            if (inputJenisAbsen) inputJenisAbsen.value = statusKehadiran;

                            const inputWajah = document.getElementById('input-status-wajah');
                            if (inputWajah) inputWajah.value = 'terverifikasi';

                            loadingStatus.innerHTML = statusKehadiran;
                            loadingStatus.className = statusKehadiran.includes("Tepat Waktu") || statusKehadiran.includes("Ikut")
                                ? "text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full"
                                : "text-[10px] font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded-full";

                            // Kirim via fetch API dengan FormData agar lolos validasi Controller Laravel
                            if (!window.isHoldingTimeout) {
                                window.isHoldingTimeout = true;
                                setTimeout(async () => {
                                    isFaceRecognized = true;
                                    const formAbsenTarget = document.getElementById('form-absen');
                                    
                                    if (formAbsenTarget) {
                                        const formData = new FormData(formAbsenTarget);
                                        try {
                                            const response = await fetch(formAbsenTarget.action, {
                                                method: 'POST',
                                                body: formData,
                                                headers: {
                                                    'X-Requested-With': 'XMLHttpRequest'
                                                }
                                            });

                                            if (response.ok) {
                                                // Diperbaiki dari "/riwayat" menjadi "/dashboard" agar sesuai route web.php
                                                alert("Absen Anda sudah dicatat!");
                                                window.location.href = "/dashboard"; 
                                            } else {
                                                const errRes = await response.json();
                                                console.error("Gagal menyimpan:", errRes);
                                                alert("Gagal absen: " + (errRes.message || "Periksa kembali data Anda."));
                                                window.isHoldingTimeout = false; // Reset agar bisa coba lagi jika gagal
                                            }
                                        } catch (error) {
                                            console.error("Error submitting via fetch:", error);
                                            formAbsenTarget.submit();
                                        }
                                    }
                                }, 2000); 
                            }
                        } 
                        else {
                            isFaceRecognized = false; 
                            loadingStatus.innerText = "Wajah Tidak Dikenal";
                            loadingStatus.className = "text-[10px] font-bold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full";
                        }
                    });
                } else if (resizedDetections.length === 0 && !isFaceRecognized) {
                    loadingStatus.innerText = "SCAN READY";
                    loadingStatus.className = "text-[10px] font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full";
                }
            }, 450);
        });

        inisialisasiAbsen();
    });
</script>
</x-app-layout>