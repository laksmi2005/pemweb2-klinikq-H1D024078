<div class="space-y-8 animate-page">
    {{-- ===== PAGE HEADER ===== --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-teal-600 mb-1">Admin Dashboard</p>
            <h1 class="font-display text-3xl font-extrabold text-slate-900 tracking-tight">Selamat datang,
                {{ Auth::user()->name }}.
            </h1>
            <p class="text-slate-500 mt-1.5 text-sm">Ringkasan performa klinik hari ini.</p>
        </div>
        <div
            class="flex items-center gap-2 text-sm font-medium text-slate-500 bg-white px-4 py-2 rounded-xl border border-slate-100 shadow-sm w-fit">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-teal-500" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            {{ now()->translatedFormat('d F Y') }}
        </div>
    </div>

    {{-- ===== STAT CARDS ===== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">


        @foreach($stats as $s)
            <div
                class="card p-6 relative overflow-hidden group hover:-translate-y-0.5 hover:shadow-md transition-all duration-300">
                <div class="flex items-start justify-between mb-4">
                    <div class="p-2.5 rounded-xl {{ $colorMap[$s['color']] }}">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $s['icon'] }}" />
                        </svg>
                    </div>
                </div>
                <p class="text-2xl font-display font-extrabold text-slate-800">{{ $s['value'] }}</p>
                <p class="text-sm font-semibold text-slate-600 mt-0.5">{{ $s['label'] }}</p>
                <p class="text-xs text-slate-400 mt-0.5">{{ $s['sub'] }}</p>
            </div>
        @endforeach

    </div>

    {{-- ===== CHART ROW ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Bar Chart: Kunjungan per Poli --}}
        <div class="card p-7">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="font-display font-bold text-slate-800">Kunjungan per Poli</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Distribusi total semua waktu</p>
                </div>
                <span class="badge badge-teal">{{ $totalKunjungan }} total</span>
            </div>
            <div class="relative h-64">
                <canvas id="chartPoli"></canvas>
            </div>
        </div>

        {{-- Doughnut Chart: Kunjungan per Dokter --}}
        <div class="card p-7">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="font-display font-bold text-slate-800">Kunjungan per Dokter</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Proporsi beban kerja dokter</p>
                </div>
            </div>
            <div class="relative h-64 flex items-center justify-center">
                <canvas id="chartDokter"></canvas>
            </div>
        </div>
    </div>

    {{-- Chart.js Init Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const teal = ['#14b8a6', '#0d9488', '#0f766e', '#134e4a', '#5eead4', '#2dd4bf'];
            const colors = ['#14b8a6', '#0d9488', '#0f766e', '#5eead4', '#2dd4bf', '#99f6e4', '#a7f3d0', '#34d399'];

            // Bar: per Poli
            const ctxPoli = document.getElementById('chartPoli');
            if (ctxPoli) {
                new Chart(ctxPoli, {
                    type: 'bar',
                    data: {
                        labels: @json($labelsPoli),
                        datasets: [{
                            label: 'Jumlah Kunjungan',
                            data: @json($dataPoli),
                            backgroundColor: teal,
                            borderRadius: 8,
                            borderSkipped: false,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }

            // Doughnut: per Dokter
            const ctxDokter = document.getElementById('chartDokter');
            if (ctxDokter) {
                new Chart(ctxDokter, {
                    type: 'doughnut',
                    data: {
                        labels: @json($labelsDokter),
                        datasets: [{
                            data: @json($dataDokter),
                            backgroundColor: colors,
                            borderWidth: 2,
                            borderColor: '#fff',
                            hoverOffset: 8,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '65%',
                        plugins: {
                            legend: {
                                position: 'right',
                                labels: { font: { size: 11 }, boxWidth: 12, padding: 12 }
                            }
                        }
                    }
                });
            }
        });
    </script>

    {{-- ===== RANKING ROW ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

        {{-- Poli Terfavorit --}}
        <div
            class="lg:col-span-2 bg-gradient-to-br from-healing-mint-50 to-healing-teal-50 rounded-2xl p-7 text-slate-800 border border-healing-teal-100 shadow-sm relative overflow-hidden">
            <div
                class="absolute top-0 right-0 w-48 h-48 bg-healing-teal-200/20 rounded-full blur-3xl pointer-events-none">
            </div>
            <div
                class="absolute bottom-0 left-0 w-32 h-32 bg-healing-mint-200/20 rounded-full blur-2xl pointer-events-none">
            </div>

            <h3 class="font-display font-bold mb-1 relative z-10 text-slate-800">Poli Terfavorit</h3>
            <p class="text-xs text-slate-500 mb-6 relative z-10">Ranking berdasarkan total kunjungan</p>

            <div class="space-y-3 relative z-10">
                @foreach($topPoli as $idx => $poli)
                    <div
                        class="flex items-center gap-3 p-3.5 rounded-xl bg-white border border-slate-100 shadow-sm hover:shadow-md transition-all">
                        <div
                            class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 font-display font-black text-sm
                                                                                {{ $idx === 0 ? 'bg-amber-100 text-amber-600' : ($idx === 1 ? 'bg-slate-100 text-slate-500' : 'bg-healing-teal-100 text-healing-teal-600') }}">
                            {{ $idx + 1 }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-sm text-slate-800 truncate">{{ $poli->nama_poli }}</p>
                            <p class="text-[10px] text-slate-400 font-mono">{{ $poli->kode_poli }}</p>
                        </div>
                        <span
                            class="font-display font-black text-xl text-healing-teal-600">{{ $poli->kunjungans_count }}</span>
                    </div>
                @endforeach
            </div>

            <p class="text-[10px] text-slate-400 mt-6 text-center relative z-10">
                Data per {{ now()->translatedFormat('d M Y, H:i') }}
            </p>
        </div>

    </div>

    {{-- ===== QUICK LINKS ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        @php
            $links = [
                ['label' => 'Kelola Poli', 'route' => 'admin.poli.index', 'desc' => App\Models\Poli::count() . ' poli aktif', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v12'],
                ['label' => 'Kelola Dokter', 'route' => 'admin.dokter.index', 'desc' => App\Models\Dokter::count() . ' dokter', 'icon' => 'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804'],
                ['label' => 'Kelola Pasien', 'route' => 'admin.pasien.index', 'desc' => App\Models\Pasien::count() . ' pasien', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857'],
            ];
        @endphp
        @foreach($links as $link)
            <a href="{{ route($link['route']) }}"
                class="card p-5 flex items-center gap-4 hover:-translate-y-0.5 hover:shadow-md transition-all group">
                <div
                    class="w-10 h-10 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center group-hover:bg-teal-100 transition-colors shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $link['icon'] }}" />
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-slate-800">{{ $link['label'] }}</p>
                    <p class="text-xs text-slate-400">{{ $link['desc'] }}</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-4 w-4 text-slate-300 ml-auto group-hover:text-teal-500 group-hover:translate-x-0.5 transition-all"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
        @endforeach
    </div>
</div>